@extends('layouts.admin')
@section('title', 'Vehicles')
@section('page_title', 'Training Vehicle Fleet')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search Registration Number..."></div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="Two-Wheeler" @selected(request('type') === 'Two-Wheeler')>Two-Wheeler</option>
                    <option value="Four-Wheeler" @selected(request('type') === 'Four-Wheeler')>Four-Wheeler</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Available" @selected(request('status') === 'Available')>Available</option>
                    <option value="Under Service" @selected(request('status') === 'Under Service')>Under Service</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Filter</button>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-success">+Add</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Registration No</th><th>Vehicle Type</th><th>Status</th><th>Lessons Logged</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @foreach($vehicles as $v)
                    <tr>
                        <td class="fw-bold">{{ $v->reg_no }}</td>
                        <td>{{ $v->type }}</td>
                        <td><span class="badge bg-{{ $v->status === 'Available' ? 'success' : 'danger' }}">{{ $v->status }}</span></td>
                        <td>{{ $v->lessons_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.vehicles.show', $v) }}" class="btn btn-sm btn-outline-primary">History</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.vehicles.edit', $v) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('admin.vehicles.destroy', $v) }}" data-name="{{ $v->reg_no }}">Delete</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $vehicles->links() }}</div>
</div>
@endsection
