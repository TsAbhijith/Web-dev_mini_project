@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="display-5 mb-4">Checkout</h1>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if (empty($cartItems))
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h3 class="mt-3">Your Cart is Empty</h3>
            <p class="text-muted">You can't checkout with an empty cart. Add some books to get started!</p>
            <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">Browse All Books</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h4>Payment Information</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('order.place') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="cardName" class="form-label">Name on card</label>
                                <input type="text" class="form-control" id="cardName" placeholder="Full name as displayed on card" required>
                            </div>
                            <div class="mb-3">
                                <label for="cardNumber" class="form-label">Credit card number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-credit-card"></i></span>
                                    <input type="text" class="form-control" id="cardNumber" placeholder="XXXX-XXXX-XXXX-XXXX" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiration" class="form-label">Expiration</label>
                                    <input type="text" class="form-control" id="expiration" placeholder="MM/YY" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" placeholder="123" required>
                                </div>
                            </div>
                            <hr class="my-4">
                            <button class="w-100 btn btn-primary btn-lg" type="submit">
                                <i class="bi bi-lock"></i> Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h4>Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @foreach ($cartItems as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item['book']->image }}" alt="{{ $item['book']->title }}" style="width: 50px; height: auto; margin-right: 15px;">
                                        <div>
                                            <h6 class="my-0">{{ $item['book']->title }}</h6>
                                            <small class="text-muted">Quantity: {{ $item['quantity'] }}</small>
                                        </div>
                                    </div>
                                    <span class="text-muted">${{ number_format($item['book']->price * $item['quantity'], 2) }}</span>
                                </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between">
                                <h5 class="fw-bold">Total (USD)</h5>
                                <h5 class="fw-bold">${{ number_format($totalAmount, 2) }}</h5>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
