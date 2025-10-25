<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <h1>Invoice #{{ $sale->id }}</h1>
    <p>Date: {{ $sale->sale_date }}</p>
    <p>Customer: {{ $sale->customer->name }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->saleItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->unit_price }}</td>
                    <td>{{ $item->total_price }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right">Subtotal</td>
                <td>{{ $sale->total_amount - $sale->vat + $sale->discount }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right">Discount</td>
                <td>{{ $sale->discount }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right">VAT</td>
                <td>{{ $sale->vat }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right">Total</td>
                <td>{{ $sale->total_amount }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>