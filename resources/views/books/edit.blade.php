@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title"
                class="form-control"
                value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label>Author</label>
            <input type="text" name="author"
                class="form-control"
                value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn"
                class="form-control"
                value="{{ $book->isbn }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category"
                class="form-control"
                value="{{ $book->category }}" required>
        </div>

        <div class="mb-3">
            <label>Available Copies</label>
            <input type="number" name="copies_available"
                class="form-control"
                value="{{ $book->copies_available }}" min="0" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection