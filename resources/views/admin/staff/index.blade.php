@extends('layouts.admin')
@section('title', 'Staff Accounts')
@section('page_title', 'Admin & Staff Account Management')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold">System Users</span>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary btn-sm">+ Create User Account</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge bg-{{ $u->role === 'admin' ? 'danger' : 'primary' }} text-uppercase">{{ $u->role }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.staff.edit', $u) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @if(auth()->id() !== $u->id)
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('admin.staff.destroy', $u) }}" data-name="{{ $u->name }}">Delete</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $users->links() }}</div>
</div>
@endsection
