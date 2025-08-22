<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Order Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        h2 { margin-bottom: 0; }
    </style>
</head>
<body>

    <h2>Purchase Order</h2>
    <p><strong>Order No:</strong> {{ $order->order_no }}</p>
    <p><strong>Email:</strong> {{ $order->billing_email }}</p>
    <p><strong>Name:</strong> {{ $order->billing_name }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->billing_total, 0, ',', '.') }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Variant</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($order->orderProducts as $op)
            <tr>
                <td>{{ $op->productTag->product->name }}</td>
                <td>{{ $op->productTag->name }}</td>
                <td>{{ $op->quantity }}</td>
                <td style="text-align:right;">Rp {{ number_format($op->price, 0, ',', '.') }}</td>
                <td style="text-align:right;">Rp {{ number_format($op->price * $op->quantity, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">Diskon</th>
                <th style="text-align:right;">Rp {{ number_format($order->billing_discount, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="4" style="text-align:right;">Total</th>
                <th style="text-align:right;">Rp {{ number_format($order->billing_subtotal, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="4" style="text-align:right;">Tax</th>
                <th style="text-align:right;">Rp {{ number_format($order->billing_tax, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="4" style="text-align:right;">Grand Total</th>
                <th style="text-align:right;">Rp {{ number_format($order->billing_total, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

</body>
</html>
