@extends('layouts.app')
@section('title', 'Members')
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Members Management</h2>
    <a href="{{ route('members.create') }}"
       class="btn btn-primary">
        Add New Member
    </a>
</div>


@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Member No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($members as $member)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $member->member_no }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->phone }}</td>
                <td>
                    <a href="{{ route('members.edit', $member->id) }}"
                       class="btn btn-sm btn-secondary">
                        Edit
                    </a>
                    <button type="button"
        class="btn btn-sm btn-danger"
        onclick="document.getElementById('delete-member-{{ $member->id }}').showModal()">
    Delete
</button>

<dialog id="delete-member-{{ $member->id }}"
        style="border: none; border-radius: 10px;
               padding: 24px; width: min(420px, 90vw);">

    <h5 class="mb-3">Delete Member</h5>

    <hr>

    <p>
        Are you sure you want to delete
        <strong>{{ $member->name }}</strong>?
    </p>

    <p class="text-muted">
        This action cannot be undone.
    </p>

    <hr>

    <form action="{{ route('members.destroy', $member->id) }}"
          method="POST">

        @csrf
        @method('DELETE')

        <div class="d-flex justify-content-end gap-2">

            <button type="button"
                    class="btn btn-secondary"
                    onclick="this.closest('dialog').close()">
                Cancel
            </button>

            <button type="submit" class="btn btn-danger">
                Delete Member
            </button>

        </div>
    </form>

</dialog>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    No members found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection