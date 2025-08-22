@extends('layouts.app')
@section('title', 'Checkout')
@section('content')

<div class="container py-5">
    <div class="row">
        <!-- Billing Form -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4">Checkout</h3>
                    <h5 class="mb-3 text-muted">Billing Details</h5>
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Email Address</label>
                            @guest
                                <input type="email" name="email" class="form-control rounded-pill" required>
                            @else
                                <input type="email" name="email" class="form-control rounded-pill" 
                                       value="{{ auth()->user()->email }}" readonly required>
                            @endguest
                        </div>

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control rounded-pill" required>
                        </div>

                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control rounded-pill" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" name="city" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Province</label>
                                <input type="text" name="province" class="form-control rounded-pill" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Postal Code</label>
                                <input type="text" name="postal_code" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control rounded-pill" required>
                            </div>
                        </div>

                        <h5 class="mt-4 mb-3 text-muted">Payment Details</h5>
                        <div class="mb-3">
                            <label>Name on card</label>
                            <input type="text" name="name_on_card" class="form-control rounded-pill" required>
                        </div>
                        <div class="mb-4">
                            <label>Credit Card</label>
                            <input type="text" name="credit_card" class="form-control rounded-pill" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow-sm hover-scale">
                            Complete Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Your Order</h4>
                    @foreach (Cart::instance('default')->content() as $item)
                        <div class="d-flex align-items-center mb-3 p-2 rounded-3 bg-light hover-shadow">
                            <img src="{{ productImage($item->model->image) }}" class="rounded me-3" 
                                 style="width:80px;height:80px;object-fit:cover;">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $item->model->name }}</h6>
                                <p class="text-muted">{{ $item->model->details }}</p>
                                   @php
                                        $rollQtys = is_array($item->options->roll_qty) 
                                            ? $item->options->roll_qty 
                                            : json_decode($item->options->roll_qty, true);
                                        $totalRollQty = array_sum($rollQtys);
                                    @endphp
                                    <p>Qty : {{ implode(', ', $rollQtys) }}</p>
                                    
                                <div>
                                    <span class="badge bg-primary rounded-pill" style="font-size: 14px">{{ $totalRollQty }} Kg</span>
                                    <span class="fw-bold text-success ms-2" style="font-size: 16px">{{ format_rp($item->subtotal) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <strong>{{ format_rp($subtotal) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tax ({{ config('cart.tax') }}%)</span>
                        <strong>{{ format_rp($tax) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="fw-bold">Total</span>
                        <strong class="text-success">{{ format_rp($total) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
