@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-5">
                    <img src="{{ $book->image }}" class="img-fluid rounded-start" alt="{{ $book->title }}">
                </div>
                <div class="col-md-7">
                    <h1 class="display-5">{{ $book->title }}</h1>
                    <h5 class="text-muted">{{ $book->author }}</h5>
                    <p class="lead">{{ $book->description }}</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">${{ $book->price }}</h2>
                        <p class="text-muted fs-5">In Stock: {{ $book->stock }}</p>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <form action="{{ route('cart.add', $book->id) }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $book->stock }}">
                                <button class="btn btn-primary btn-lg" type="submit" @if($book->stock == 0) disabled @endif>
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                            @if($book->stock == 0)
                                <p class="text-danger">Out of Stock</p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Related Books</h4>
                </div>
                <div class="card-body">
                    {{-- In a real application, you would pass related books from the controller --}}
                    <p>This is where you could show related books.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
