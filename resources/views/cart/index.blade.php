@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="display-5 mb-4">Your Shopping Cart</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (empty($cartItems))
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h3 class="mt-3">Your Cart is Empty</h3>
            <p class="text-muted">Looks like you haven't added any books to your cart yet. Start exploring our collection and find your next great read!</p>
            <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">Browse All Books</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                @php $grandTotal = 0; @endphp
                @foreach ($cartItems as $item)
                    @php
                        $itemTotal = $item['book']->price * $item['quantity'];
                        $grandTotal += $itemTotal;
                    @endphp
                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-2">
                                <img src="{{ $item['book']->image }}" class="img-fluid rounded-start" alt="{{ $item['book']->title }}">
                            </div>
                            <div class="col-md-10">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="card-title">{{ $item['book']->title }}</h5>
                                            <p class="card-text text-muted">{{ $item['book']->author }}</p>
                                        </div>
                                        <div>
                                            <form action="{{ route('cart.remove', $item['book']->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <form action="{{ route('cart.update', $item['book']->id) }}" method="POST" class="d-flex align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group">
                                                <button class="btn btn-outline-secondary quantity-minus" type="button">-</button>
                                                <input type="text" name="quantity" value="{{ $item['quantity'] }}" class="form-control text-center quantity-input" style="width: 60px;">
                                                <button class="btn btn-outline-secondary quantity-plus" type="button">+</button>
                                                <button class="btn btn-primary btn-sm ms-2" type="submit">Update</button>
                                            </div>
                                        </form>
                                        <p class="mb-0"><strong>${{ number_format($itemTotal, 2) }}</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <p>Subtotal</p>
                            <p>${{ number_format($grandTotal, 2) }}</p>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5 class="fw-bold">Grand Total</h5>
                            <h5 class="fw-bold">${{ number_format($grandTotal, 2) }}</h5>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quantityInputs = document.querySelectorAll('.quantity-input');

        quantityInputs.forEach(function (input) {
            const minusBtn = input.parentElement.querySelector('.quantity-minus');
            const plusBtn = input.parentElement.querySelector('.quantity-plus');

            minusBtn.addEventListener('click', function () {
                let currentValue = parseInt(input.value);
                if (currentValue > 1) {
                    input.value = currentValue - 1;
                }
            });

            plusBtn.addEventListener('click', function () {
                let currentValue = parseInt(input.value);
                input.value = currentValue + 1;
            });
        });
    });
</script>
@endsection
