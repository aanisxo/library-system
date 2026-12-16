@extends('layouts.app')
@section('title', 'Edit Member')
@section('content')

<h2>Edit Member</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('members.update', $member->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Member No.</label>
        <input type="text" name="member_no"
               class="form-control"
               value="{{ old('member_no', $member->member_no) }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $member->name) }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email"
               class="form-control"
               value="{{ old('email', $member->email) }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="tel" name="phone"
       class="form-control"
       value="{{ old('phone', $member->phone) }}"
       pattern="[0-9]{10}"
       maxlength="10"
       inputmode="numeric"
       oninvalid="if(this.validity.patternMismatch) this.setCustomValidity('Please enter exactly 10 digits.')"
       oninput="this.setCustomValidity('')"
       required>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Member
    </button>

    <a href="{{ route('members.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection