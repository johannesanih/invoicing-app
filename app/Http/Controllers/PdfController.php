<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class PdfController extends Controller
{
    public function invoice(Invoice $invoice)
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['user', 'customer', 'items', 'payments']);

        return Pdf::loadView('pdf.invoice', compact('invoice'))
            ->stream($invoice->number . '.pdf');
    }

    public function receipt(Payment $payment)
    {
        $invoice = $payment->invoice;

        Gate::authorize('view', $invoice);

        $invoice->load(['user', 'customer', 'items']);

        return Pdf::loadView('pdf.receipt', compact('payment', 'invoice'))
            ->stream($payment->receiptNumber() . '.pdf');
    }
}