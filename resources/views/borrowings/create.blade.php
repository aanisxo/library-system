@extends('layouts.app')
@section('title', 'Borrow a Book')
@section('content')
<h2>Borrow a Book</h2>

<form action="{{ route('borrowings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Book</label>
        <select name="book_id" class="form-select">
            <option value="">-- Select book --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                    {{ $book->title }} ({{ $book->copies_available }} available)
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Member</label>
        <select name="member_id" class="form-select">
            <option value="">-- Select member --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                    {{ $member->name }} ({{ $member->member_no }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Borrow Date</label>
        <input type="date" name="borrow_date" class="form-control"
               value="{{ old('borrow_date', date('Y-m-d')) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" class="form-control"
               value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}">
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection