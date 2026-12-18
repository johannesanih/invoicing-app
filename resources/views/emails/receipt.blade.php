@use('App\Support\Money')
<p>Hello {{ $payment->invoice->customer->name }},</p>

@if ($note)
    <p>{{ $note }}</p>
@endif

<p>
    Thank you for your payment of <strong>{{ Money::format($payment->amount) }}</strong>
    on {{ $payment->paid_at->format('d M Y') }}.
    Your receipt <strong>{{ $payment->receiptNumber() }}</strong> for invoice
    {{ $payment->invoice->number }} is attached.
</p>

<p>Thank you,<br>{{ $payment->invoice->user->name }}</p>