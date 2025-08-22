@extends('layouts.app')
@section('title', 'Cart')
@section('content')

<div class="container my-5">
    <h2 class="mb-4 text-center fw-bold">
        🛒 Shopping Cart
    </h2>

    @if (Cart::instance('default')->countItems() > 0)
        <p class="text-muted mb-4">
            {{ Cart::instance('default')->countItems() }} item(s) in your cart
        </p>

        <div class="row g-3">
            @foreach (Cart::instance('default')->content() as $item)
                <div class="col-12">
                    <div class="card shadow-sm p-3 border-0 rounded-4">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <a href="{{ route('shop.show', $item->model->slug) }}">
                                    <img src="{{ productImage($item->model->image) }}" class="img-fluid rounded-3" style="max-height: 100px;">
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('shop.show', $item->model->slug) }}" class="text-decoration-none">
                                    <h5 class="fw-bold text-dark mb-1">{{ $item->model->name }}</h5>
                                    <p class="text-muted small mb-1">{{ $item->model->details }}</p>
                                    @php
                                        $rollQtys = is_array($item->options->roll_qty) 
                                            ? $item->options->roll_qty 
                                            : json_decode($item->options->roll_qty, true);
                                    @endphp
                                    <p class="small text-muted">Qty: {{ implode(', ', $rollQtys) }}</p>
                                    <span class="badge bg-primary rounded-pill">{{ format($item->qty) }} Kg</span>
                                     <span class="badge bg-primary rounded-pill">{{ format($item->options->totalQtyAll) }} Kg</span>
                                     
                                </a>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select quantity" data-id="{{ $item->rowId }}" data-productQuantity="{{ $item->model->quantity }}" hidden>
                                    @for ($i = 1; $i < 10; $i++)
                                        <option value="{{ $i }}" {{ $item->qty == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2 text-end fw-bold">
                                {{ format_rp($item->subtotal) }}
                            </div>
                            <div class="col-md-2 text-end">
                                <form action="{{ route('cart.destroy', [$item->rowId, 'default']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm rounded-pill">Remove</button>
                                </form>
                                <form action="{{ route('cart.save-later', $item->rowId) }}" method="POST" class="d-inline mt-2">
                                    @csrf
                                    <button class="btn btn-outline-success btn-sm rounded-pill">Save for Later</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <hr class="my-4">

        <!-- Cart Summary -->
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h5 class="fw-bold mb-3">Order Summary</h5>
            <p class="d-flex justify-content-between">
                <span class="text-muted">Subtotal</span>
                <span>{{ format_rp(Cart::subtotal()) }}</span>
            </p>
            <p class="d-flex justify-content-between">
                <span class="text-muted">Tax ({{ config('cart.tax') }}%)</span>
                <span>{{ format_rp(Cart::tax()) }}</span>
            </p>
            <hr>
            <p class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span>{{ format_rp(Cart::total()) }}</span>
            </p>
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Continue Shopping</a>
                <a href="{{ route('checkout.index') }}" class="btn btn-success rounded-pill px-4">Proceed to Checkout</a>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center rounded-4 p-4">
            <h4>No items in your cart</h4>
            <a href="{{ route('shop.index') }}" class="btn btn-primary rounded-pill mt-3 px-4">Start Shopping</a>
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
    document.querySelectorAll('.quantity').forEach(select => {
        select.addEventListener('change', function() {
            const id = this.dataset.id;
            const productQuantity = this.dataset.productquantity;
            axios.patch('/cart/' + id, {
                quantity: this.value,
                productQuantity: productQuantity
            }).then(() => {
                window.location.reload();
            }).catch(() => {
                window.location.reload();
            });
        });
    });
</script>
@endsection
