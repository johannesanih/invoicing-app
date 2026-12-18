@use('App\Support\Money')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->number }}</title>
    @include('pdf.styles')
</head>
<body>
    <table class="plain">
        <tr>
            <td>
                <h1>INVOICE</h1>
                <div class="muted">{{ $invoice->number }}</div>
            </td>
            <td class="right">
                <strong>{{ $invoice->user->name }}</strong><br>
                {{ $invoice->user->email }}
            </td>
        </tr>
    </table>

    <table class="plain" style="margin-top: 24px;">
        <tr>
            <td>
                <div class="muted">Bill to</div>
                <strong>{{ $invoice->customer->name }}</strong><br>
                {{ $invoice->customer->email }}<br>
                {{ $invoice->customer->address }}
            </td>
            <td class="right">
                Issued: {{ $invoice->issue_date->format('d M Y') }}<br>
                Due: {{ $invoice->due_date->format('d M Y') }}<br>
                Status: <strong>{{ $invoice->displayStatus() }}</strong>
            </td>
        </tr>
    </table>

    <h3>Items</h3>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th class="right">Unit price</th>
                <th class="right">Line total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="right">{{ Money::format($item->unit_price) }}</td>
                    <td class="right">{{ Money::format($item->lineTotal()) }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" class="right">Total</td>
                <td class="right">{{ Money::format($invoice->total()) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="plain" style="margin-top: 16px;">
        <tr>
            <td class="right">
                Paid so far: {{ Money::format($invoice->amountPaid()) }}<br>
                <strong>Balance due: {{ Money::format($invoice->balanceDue()) }}</strong>
            </td>
        </tr>
    </table>

    @if ($invoice->notes)
        <div class="box">
            <span class="muted">Notes</span><br>
            {{ $invoice->notes }}
        </div>
    @endif
</body>
</html>