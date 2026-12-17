@use('App\Support\Money')
<x-layout title="Invoices">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Invoices</h1>
        <a href="{{ route('invoices.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">New invoice</a>
    </div>

    @if ($invoices->isEmpty())
        <p class="text-slate-500">No invoices yet.</p>
    @else
        <div class="overflow-hidden rounded-xl bg-white shadow">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Number</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Due</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="font-medium text-indigo-600 hover:underline">{{ $invoice->number }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $invoice->customer->name }}</td>
                            <td class="px-4 py-3">{{ $invoice->due_date->format('d M Y') }}</td>
                            <td class="px-4 py-3"><x-status-badge :invoice="$invoice" /></td>
                            <td class="px-4 py-3 text-right">{{ Money::format($invoice->total()) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layout>