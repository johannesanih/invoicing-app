@use('App\Support\Money')
<x-layout title="Dashboard">
    <h1 class="mb-6 text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-slate-500">Received (all time)</p>
            <p class="mt-1 text-2xl font-bold text-green-600">{{ Money::format($received) }}</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-slate-500">Received this month</p>
            <p class="mt-1 text-2xl font-bold text-green-600">{{ Money::format($receivedThisMonth) }}</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-slate-500">Outstanding</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ Money::format($outstanding) }}</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm text-slate-500">Overdue</p>
            <p class="mt-1 text-2xl font-bold text-red-600">{{ Money::format($overdueAmount) }}</p>
            <p class="text-sm text-slate-500">{{ $overdueCount }} {{ \Illuminate\Support\Str::plural('invoice', $overdueCount) }}</p>
        </div>
    </div>

    <div class="mt-10 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Recent invoices</h2>
        <a href="{{ route('invoices.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">New invoice</a>
    </div>

    @if ($recentInvoices->isEmpty())
        <p class="mt-4 text-slate-500">No invoices yet.</p>
    @else
        <div class="mt-4 overflow-hidden rounded-xl bg-white shadow">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Number</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Balance due</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recentInvoices as $invoice)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="font-medium text-indigo-600 hover:underline">{{ $invoice->number }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $invoice->customer->name }}</td>
                            <td class="px-4 py-3">{{ $invoice->displayStatus() }}</td>
                            <td class="px-4 py-3 text-right">{{ Money::format($invoice->balanceDue()) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layout>