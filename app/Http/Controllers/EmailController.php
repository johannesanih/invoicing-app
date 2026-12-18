<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceMail;
use App\Mail\ReceiptMail;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class EmailController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['user', 'customer', 'items', 'payments']);

        $choices = $invoice->payments
            ->map(fn ($payment) => 'payment:' . $payment->id)
            ->prepend('invoice')
            ->all();

        $validated = $request->validate([
            'document' => ['required', Rule::in($choices)],
            'email' => ['required', 'email', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $note = $validated['note'] ?? null;

        if ($validated['document'] === 'invoice') {
            $mail = new InvoiceMail($invoice, $note);
            $label = 'Invoice ' . $invoice->number;
        } else {
            $payment = $invoice->payments->firstWhere('id', (int) substr($validated['document'], 8));
            $mail = new ReceiptMail($payment, $note);
            $label = 'Receipt ' . $payment->receiptNumber();
        }

        try {
            Mail::to($validated['email'])->send($mail);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'email' => 'The email could not be sent. Please try again.',
            ]);
        }

        return back()->with('success', "{$label} was sent to {$validated['email']}.");
    }
}