@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5">Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Order Details</h4>
                </div>
                <div class="card-body">
                    <p><strong>Order Date:</strong><br>{{ $order->created_at->format('M d, Y H:i A') }}</p>
                    <p><strong>Status:</strong><br>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'shipped' ? 'info' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p><strong>Total Amount:</strong><br><span class="fs-4 fw-bold">${{ number_format($order->total_amount, 2) }}</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Items Ordered</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach ($orderItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item['book']->image }}" alt="{{ $item['book']->title }}" style="width: 60px; height: auto; margin-right: 15px;">
                                    <div>
                                        <h6 class="my-0">{{ $item['book']->title }}</h6>
                                        <small class="text-muted">{{ $item['book']->author }}</small>
                                    </div>
                                </div>
                                <div>
                                    <p class="mb-0">Qty: {{ $item['quantity'] }}</p>
                                    <p class="mb-0 fw-bold">${{ number_format($item['book']->price * $item['quantity'], 2) }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
