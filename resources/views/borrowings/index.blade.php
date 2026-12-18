@extends('layouts.app')
@section('title', 'Borrowings')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Borrowings</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th><th>Book</th><th>Member</th><th>Borrowed</th>
            <th>Due</th><th>Returned</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($borrowings as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->book->title }}</td>
            <td>{{ $b->member->name }}</td>
            <td>{{ $b->borrow_date }}</td>
            <td>{{ $b->due_date }}</td>
            <td>{{ $b->return_date ?? '-' }}</td>
            <td>
                <span class="badge {{ $b->status === 'Returned' ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ $b->status }}
                </span>
            </td>
            <td>
                @if ($b->status === 'Borrowed')
                    <form action="{{ route('borrowings.return', $b) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-success">Return</button>
                    </form>
                @endif
                <a href="{{ route('borrowings.edit', $b) }}" class="btn btn-sm btn-secondary">Edit</a>
                <form action="{{ route('borrowings.destroy', $b) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center">No borrowing records yet.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection