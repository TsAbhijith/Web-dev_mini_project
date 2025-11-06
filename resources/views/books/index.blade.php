@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5">Explore Our Collection</h1>
        </div>
        <div class="col-md-4">
            <form action="{{ route('books.index') }}" method="GET" class="d-flex">
                <input class="form-control me-2" type="search" name="search" placeholder="Search by title or author" aria-label="Search" value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Search</button>
                @if(request('search'))
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                @endif
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($books as $book)
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm card-equal-height">
                    <img src="{{ $book->image }}" class="card-img-top" alt="{{ $book->title }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted">{{ $book->author }}</p>
                        <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            </div>
                            <strong class="text-muted">${{ $book->price }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="text-center py-5">
                    <i class="bi bi-book fs-1 text-muted"></i>
                    <h3 class="mt-3">No Books Found</h3>
                    <p class="text-muted">We couldn't find any books matching your search. Try a different search term or browse our full collection.</p>
                    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">Browse All Books</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection
