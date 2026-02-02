<?php

namespace App\Http\Controllers\Invoice;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show(Request $request, Invoice $invoice)
    {
        // ensure tenant scope is applied by global scope
        $view = $request->query('view', 'standard');

        if (!in_array($view, ['standard','matrix','thermal'])) {
            abort(404);
        }

        $template = "invoices." . $view;

        return view($template, compact('invoice'));
    }

    public function pdf(Request $request, Invoice $invoice)
    {
        $html = view('invoices.standard', compact('invoice'))->render();

        // If barryvdh/laravel-dompdf available, use it
        if (class_exists(\Barryvdh\DomPDF\Facade::class)) {
            return \PDF::loadHTML($html)->download($invoice->invoice_number . '.pdf');
        }

        return response($html, 200, ['Content-Type' => 'text/html']);
    }

    public function thermal(Request $request, Invoice $invoice)
    {
        $width = $request->query('width', '58'); // 58 or 80
        $template = 'invoices.thermal';

        $html = view($template, compact('invoice','width'))->render();

        return response($html, 200, ['Content-Type' => 'text/plain']);
    }

    public function print(Request $request, Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $printer = $invoice->tenant->printers()->where('is_default', true)->first();
        if (! $printer) {
            return redirect()->back()->with('error', 'No default printer configured for this tenant');
        }

        // dispatch print job
        \App\Jobs\SendThermalPrintJob::dispatch($invoice, $printer);

        return redirect()->back()->with('status', 'Print job queued');
    }
}
