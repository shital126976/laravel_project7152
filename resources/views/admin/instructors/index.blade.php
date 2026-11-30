@extends('layouts.admin')
@section('title', 'Instructors')
@section('page_title', 'Instructor Management')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name, phone, or licence #"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Active" @selected(request('status') === 'Active')>Active</option>
                    <option value="On Leave" @selected(request('status') === 'On Leave')>On Leave</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
            @if(auth()->user()->isAdmin())
                <div class="col-md-2 text-end"><a href="{{ route('admin.instructors.create') }}" class="btn btn-success w-100">+ Add Instructor</a></div>
            @endif
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Phone</th><th>Licence Number</th><th>Status</th><th>Assigned Lessons</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @foreach($instructors as $inst)
                    <tr>
                        <td class="fw-semibold">{{ $inst->name }}</td>
                        <td>{{ $inst->phone }}</td>
                        <td>{{ $inst->licence_no }}</td>
                        <td><span class="badge bg-{{ $inst->status === 'Active' ? 'success' : 'warning text-dark' }}">{{ $inst->status }}</span></td>
                        <td>{{ $inst->lessons_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.instructors.show', $inst) }}" class="btn btn-sm btn-outline-primary">Details & Availability</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.instructors.edit', $inst) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('admin.instructors.destroy', $inst) }}" data-name="{{ $inst->name }}">Delete</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $instructors->links() }}</div>
</div>
@endsection
