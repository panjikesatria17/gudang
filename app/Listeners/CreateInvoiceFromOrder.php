<?php

namespace App\Listeners;

use App\Events\OrderTransitioned;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceIssuedMail;

class CreateInvoiceFromOrder implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(OrderTransitioned $event): void
    {
        $order = $event->order;
        $to = strtoupper($event->to);

        if ($to !== 'INVOICED') {
            return;
        }

        // Avoid duplicate invoice creation if already exists
        if (Invoice::where('order_id', $order->id)->exists()) {
            return;
        }

        $invoice = Invoice::create([
            'tenant_id' => $order->tenant_id,
            'order_id' => $order->id,
            'invoice_number' => 'INV-' . $order->order_number,
            'total' => $order->total,
            'status' => 'ISSUED',
            'issued_by' => $event->user ? $event->user->id : null,
            'due_date' => now()->addDays(7)->toDateString(),
            'meta' => ['generated_from_order' => $order->order_number],
        ]);

        foreach ($order->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item->description,
                'qty' => $item->qty,
                'price' => $item->price,
                'total' => $item->total,
            ]);
        }

        // Update invoice total (in case rounding)
        $invoice->total = $invoice->items()->sum('total');
        $invoice->save();

        // send notification email to issuer/finance if available
        try {
            $recipientEmail = $event->user->email ?? null;
            if ($recipientEmail) {
                Mail::to($recipientEmail)->send(new InvoiceIssuedMail($invoice));
            }
        } catch (\Throwable $e) {
            // don't fail the job for mail errors
            report($e);
        }

        // Dispatch a print job if the tenant has a default printer configured
        try {
            $printer = $invoice->tenant->printers()->where('is_default', true)->first();
            if ($printer) {
                \App\Jobs\SendThermalPrintJob::dispatch($invoice, $printer);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
