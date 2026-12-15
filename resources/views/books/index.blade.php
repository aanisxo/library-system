
@extends('layouts.app')
@section('title', 'Books')
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Books Management</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Add New Book</a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Available Copies</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->isbn }}</td>
                <td>{{ $book->category }}</td>
                <td>{{ $book->copies_available }}</td>
                <td>
                    <a href="{{ route('books.edit', $book->id) }}"
                       class="btn btn-sm btn-secondary">
                        Edit
                    </a>

                    <form action="{{ route('books.destroy', $book->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this book?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No books found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
