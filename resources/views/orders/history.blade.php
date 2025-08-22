@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Pesanan</h2>

    @if($orders->count())
        @foreach($orders as $order)
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>Order No:</strong> {{ $order->order_no }}  
                    <small class="text-muted ms-3">
                        {{ $order->created_at->format('d M Y H:i') }}
                    </small>
                </div>
                <span class="badge bg-success">Sukses</span>
                {{-- kalau ada kolom status bisa pakai $order->status --}}
            </div>
            <div class="card-body">
                @foreach($order->orderProducts as $op)
                <div class="d-flex align-items-center mb-2 border-bottom pb-2">
                    <div class="flex-grow-1">
                        <strong>{{ $op->productTag->product->name }}</strong>  
                        <span class="text-muted">({{ $op->productTag->name }})</span><br>
                        <small>Qty: {{ $op->quantity }}</small>
                    </div>
                    <div class="text-end">
                        Rp {{ number_format($op->productTag->product->price,0,',','.') }}
                    </div>
                </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h5 class="mb-0">Total: Rp {{ number_format($order->billing_total,0,',','.') }}</h5>
                    <a href="{{ route('orders.report', $order->id) }}" class="btn btn-sm btn-primary">
                        Download PO
                    </a>
                </div>
            </div>
        </div>
        @endforeach

        {{ $orders->links() }}
    @else
        <p>Belum ada pesanan.</p>
    @endif
</div>
@endsection
