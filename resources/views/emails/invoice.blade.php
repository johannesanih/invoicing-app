@use('App\Support\Money')
<p>Hello {{ $invoice->customer->name }},</p>

@if ($note)
    <p>{{ $note }}</p>
@endif

<p>Please find invoice <strong>{{ $invoice->number }}</strong> attached.</p>

<p>
    Total: {{ Money::format($invoice->total()) }}<br>
    Balance due: {{ Money::format($invoice->balanceDue()) }}<br>
    Due date: {{ $invoice->due_date->format('d M Y') }}
</p>

<p>Thank you,<br>{{ $invoice->user->name }}</p>