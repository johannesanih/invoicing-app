@use('App\Support\Money')
<x-layout :title="$invoice->number">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold">Invoice {{ $invoice->number }}</h1>
            <x-status-badge :invoice="$invoice" />
        </div>

        <div class="flex gap-2">
            <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-100">
                PDF
            </a>
            @foreach ($invoice->status->allowedNext() as $next)
                <form action="{{ route('invoices.status', $invoice) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $next->value }}">
                    <button type="submit"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium hover:bg-slate-100">
                        Mark as {{ $next->label() }}
                    </button>
                </form>
            @endforeach
        </div>
    </div>

    @error('status')
        <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $message }}</p>
    @enderror
    @if (session('success'))
        <p class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</p>
    @endif

    <div class="rounded-xl bg-white p-8 shadow">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Bill to</p>
                <p class="font-semibold">{{ $invoice->customer->name }}</p>
                <p class="text-sm">{{ $invoice->customer->email }}</p>
                <p class="text-sm">{{ $invoice->customer->address }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-sm">Issued: {{ $invoice->issue_date->format('d M Y') }}</p>
                <p class="text-sm">Due: {{ $invoice->due_date->format('d M Y') }}</p>
            </div>
        </div>

        <table class="mt-8 w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="py-2">Description</th>
                    <th class="py-2">Qty</th>
                    <th class="py-2 text-right">Unit price</th>
                    <th class="py-2 text-right">Line total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($invoice->items as $item)
                    <tr>
                        <td class="py-2">{{ $item->description }}</td>
                        <td class="py-2">{{ $item->quantity }}</td>
                        <td class="py-2 text-right">{{ Money::format($item->unit_price) }}</td>
                        <td class="py-2 text-right">{{ Money::format($item->lineTotal()) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t border-slate-200 font-bold">
                    <td colspan="3" class="py-3 text-right">Total</td>
                    <td class="py-3 text-right">{{ Money::format($invoice->total()) }}</td>
                </tr>
            </tfoot>
        </table>

        @if ($invoice->notes)
            <p class="mt-6 text-sm text-slate-600">Notes: {{ $invoice->notes }}</p>
        @endif
    </div>

    <div class="mt-8 rounded-xl bg-white p-8 shadow">
        <h2 class="text-lg font-semibold">Payments</h2>

        <div class="mt-3 flex gap-8 text-sm">
            <p>Paid so far: <strong class="text-green-600">{{ Money::format($invoice->amountPaid()) }}</strong></p>
            <p>Balance due: <strong class="text-amber-600">{{ Money::format($invoice->balanceDue()) }}</strong></p>
        </div>

        @if ($invoice->payments->isEmpty())
            <p class="mt-4 text-sm text-slate-500">No payments yet.</p>
        @else
            <table class="mt-4 w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="py-2">Date</th>
                        <th class="py-2">Method</th>
                        <th class="py-2">Reference</th>
                        <th class="py-2 text-right">Amount</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($invoice->payments as $payment)
                        <tr>
                            <td class="py-2">{{ $payment->paid_at->format('d M Y') }}</td>
                            <td class="py-2">{{ ucfirst($payment->method) }}</td>
                            <td class="py-2">{{ $payment->reference }}</td>
                            <td class="py-2 text-right">{{ Money::format($payment->amount) }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="font-medium text-indigo-600 hover:underline">Receipt</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if ($invoice->status === \App\Enums\InvoiceStatus::Sent)
            <h3 class="mt-8 font-semibold">Record a payment</h3>

            <form action="{{ route('invoices.payments.store', $invoice) }}" method="POST"
                  class="mt-3 grid gap-4 sm:grid-cols-2">
                @csrf

                <x-field name="amount" label="Amount (₦)" type="number" step="0.01" min="0.01" />
                <x-field name="paid_at" label="Date paid" type="date" :value="now()->toDateString()" />

                <div>
                    <label for="method" class="block text-sm font-medium">Method</label>
                    <select id="method" name="method"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        @foreach (['cash', 'transfer', 'card', 'other'] as $method)
                            <option value="{{ $method }}" @selected(old('method') === $method)>{{ ucfirst($method) }}</option>
                        @endforeach
                    </select>
                    @error('method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <x-field name="reference" label="Reference (optional)" />

                <div class="sm:col-span-2">
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                        Record payment
                    </button>
                </div>
            </form>
        @endif
    </div>

    <div class="mt-8 rounded-xl bg-white p-8 shadow">
        <h2 class="text-lg font-semibold">Email to customer</h2>

        <form action="{{ route('invoices.email', $invoice) }}" method="POST" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="document" class="block text-sm font-medium">What to send</label>
                <select id="document" name="document"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    <option value="invoice" @selected(old('document', 'invoice') === 'invoice')>
                        Invoice {{ $invoice->number }}
                    </option>
                    @foreach ($invoice->payments as $payment)
                        <option value="payment:{{ $payment->id }}" @selected(old('document') === 'payment:' . $payment->id)>
                            Receipt {{ $payment->receiptNumber() }} ({{ Money::format($payment->amount) }})
                        </option>
                    @endforeach
                </select>
                @error('document') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <x-field name="email" label="Send to" type="email" :value="$invoice->customer->email" />

            <div>
                <label for="note" class="block text-sm font-medium">Message (optional)</label>
                <textarea id="note" name="note" rows="3"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('note') }}</textarea>
                @error('note') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                Send email
            </button>
        </form>
    </div>
</x-layout>