<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceIssuedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function build()
    {
        $mail = $this->subject('Invoice Issued: ' . $this->invoice->invoice_number)
            ->view('emails.invoices.issued')
            ->with(['invoice' => $this->invoice]);

        // attach PDF if PDF generator available
        if (class_exists(\Barryvdh\DomPDF\Facade::class)) {
            try {
                $pdf = \PDF::loadView('invoices.standard', ['invoice' => $this->invoice])->output();
                $mail->attachData($pdf, $this->invoice->invoice_number . '.pdf', [
                    'mime' => 'application/pdf',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $mail;
    }
}
