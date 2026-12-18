@use('App\Support\Money')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $payment->receiptNumber() }}</title>
    @include('pdf.styles')
</head>
<body>
    <table class="plain">
        <tr>
            <td>
                <h1>RECEIPT</h1>
                <div class="muted">{{ $payment->receiptNumber() }}</div>
            </td>
            <td class="right">
                <strong>{{ $invoice->user->name }}</strong><br>
                {{ $invoice->user->email }}
            </td>
        </tr>
    </table>

    <div class="box">
        <div class="muted">Received from</div>
        <strong>{{ $invoice->customer->name }}</strong>

        <div class="muted" style="margin-top: 14px;">Amount received</div>
        <div class="big">{{ Money::format($payment->amount) }}</div>
    </div>

    <h3>Payment details</h3>
    <table>
        <tr>
            <td class="muted">Date paid</td>
            <td>{{ $payment->paid_at->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="muted">Method</td>
            <td>{{ ucfirst($payment->method) }}</td>
        </tr>
        @if ($payment->reference)
            <tr>
                <td class="muted">Reference</td>
                <td>{{ $payment->reference }}</td>
            </tr>
        @endif
        <tr>
            <td class="muted">For invoice</td>
            <td>{{ $invoice->number }}</td>
        </tr>
        <tr>
            <td class="muted">Invoice total</td>
            <td>{{ Money::format($invoice->total()) }}</td>
        </tr>
        <tr class="total">
            <td>Balance after this payment</td>
            <td>
                @if ($payment->balanceAfter() === 0)
                    Paid in full
                @else
                    {{ Money::format($payment->balanceAfter()) }}
                @endif
            </td>
        </tr>
    </table>

    <p class="muted" style="margin-top: 30px;">Thank you for your payment.</p>
</body>
</html>