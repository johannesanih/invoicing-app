@props(['invoice'])
@php
    $label = $invoice->displayStatus();
    $colors = match ($label) {
        'Draft' => 'bg-slate-100 text-slate-700',
        'Sent' => 'bg-blue-100 text-blue-700',
        'Paid' => 'bg-green-100 text-green-700',
        'Overdue' => 'bg-red-100 text-red-700',
        default => 'bg-slate-200 text-slate-500',
    };
@endphp
<span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors }}">{{ $label }}</span>