@component('mail::message')
# Your Order is sent successfully!

### Order Info
- **Email** : {{ $order->billing_email }}
- **Name**  : {{ $order->billing_name }}
- **Total** : Rp {{ number_format($order->billing_total, 0, ',', '.') }}

---

### Products
@component('mail::table')
| Product | Variant | Qty | Price | Subtotal |
|:--------|:--------|:---:|------:|---------:|
@foreach ($order->orderProducts as $op)
| {{ $op->productTag->product->name }} | {{ $op->productTag->name }} | {{ $op->qty }} | Rp {{ number_format($op->price, 0, ',', '.') }} | Rp {{ number_format($op->price * $op->qty, 0, ',', '.') }} |
@endforeach
@endcomponent

---

**Grand Total: Rp {{ number_format($order->billing_total, 0, ',', '.') }}**

@component('mail::button', ['url' => config('app.url')])
Go To The Site
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
