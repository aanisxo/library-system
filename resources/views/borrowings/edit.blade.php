@extends('layouts.app')
@section('title', 'Edit Borrowing')
@section('content')
<h2>Edit Borrowing</h2>
<p><strong>{{ $borrowing->book->title }}</strong> borrowed by <strong>{{ $borrowing->member->name }}</strong>
   on {{ $borrowing->borrow_date }}</p>

<form action="{{ route('borrowings.update', $borrowing) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" class="form-control"
               value="{{ old('due_date', $borrowing->due_date) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Return Date (fill in when the book is returned)</label>
        <input type="date" name="return_date" class="form-control"
               value="{{ old('return_date', $borrowing->return_date) }}">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection