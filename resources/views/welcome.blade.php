@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <div class="bg-body-tertiary text-dark py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Welcome to Cognitia</h1>
            <p class="lead text-muted">Your one-stop shop for all the books you love. Discover new worlds, explore fascinating ideas, and get lost in captivating stories.</p>
            <p class="mt-4">
                <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg my-2">Browse All Books</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-lg my-2">Create an Account</a>
                @endguest
            </p>
        </div>
    </div>

    {{-- Featured Books Section --}}
    <div class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Featured Books</h2>
            <div class="row">
                @foreach ($featuredBooks as $book)
                    <div class="col-md-4">
                        <div class="card mb-4 shadow-sm card-equal-height">
                            <img src="{{ $book->image }}" class="card-img-top" alt="{{ $book->title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $book->title }}</h5>
                                <p class="card-text text-muted">{{ $book->author }}</p>
                                <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    </div>
                                    <strong class="text-muted">${{ $book->price }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection