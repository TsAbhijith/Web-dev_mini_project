@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="display-5 mb-4">Your Orders</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <h3 class="mt-3">No Orders Found</h3>
            <p class="text-muted">You haven't placed any orders yet. When you do, they will appear here.</p>
            <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">Start Shopping</a>
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach ($orders as $order)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Order #{{ $order->id }}</h5>
                                    <p class="mb-1 text-muted">Total: ${{ number_format($order->total_amount, 2) }}</p>
                                    <small class="text-muted">Placed on: {{ $order->created_at->format('M d, Y') }}</small>
                                </div>
                                <div>
                                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'shipped' ? 'info' : 'warning') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary ms-3">View Details</a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
@endsection
