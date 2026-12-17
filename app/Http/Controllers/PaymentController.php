<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        Gate::authorize('update', $invoice);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', Rule::in(['cash', 'transfer', 'card', 'other'])],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $kobo = (int) round($validated['amount'] * 100);

        DB::transaction(function () use ($invoice, $validated, $kobo) {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            $locked->load(['items', 'payments']);

            if ($locked->status !== InvoiceStatus::Sent) {
                throw ValidationException::withMessages([
                    'amount' => 'Only a sent invoice can receive payments.',
                ]);
            }

            $balance = $locked->balanceDue();

            if ($kobo > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'That is more than the balance due (' . Money::format($balance) . ').',
                ]);
            }

            $locked->payments()->create([
                'amount' => $kobo,
                'paid_at' => $validated['paid_at'],
                'method' => $validated['method'],
                'reference' => $validated['reference'] ?? null,
            ]);

            if ($kobo === $balance) {
                $locked->status = InvoiceStatus::Paid;
                $locked->save();
            }
        });

        return redirect()->route('invoices.show', $invoice);
    }
}