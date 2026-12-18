<?php

namespace App\Mail;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ReceiptMail extends Mailable
{
    public function __construct(
        public Payment $payment,
        public ?string $note = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Receipt {$this->payment->receiptNumber()} from {$this->payment->invoice->user->name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.receipt');
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.receipt', [
            'payment' => $this->payment,
            'invoice' => $this->payment->invoice,
        ])->output();

        return [
            Attachment::fromData(fn () => $pdf, $this->payment->receiptNumber() . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}