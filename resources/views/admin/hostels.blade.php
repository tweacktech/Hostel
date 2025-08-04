@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Hostels</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.hostels.create') }}" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add New Hostel
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0">All Hostels</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Type</th>
                            <th>Floors</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hostels as $hostel)
                            <tr>
                                <td>
                                    @if($hostel->image)
                                        <img src="{{ asset($hostel->image) }}" alt="{{ $hostel->name }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif
                                    {{ $hostel->name }}
                                </td>
                                <td>{{ $hostel->address ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $hostel->type ? 'primary' : 'danger' }}">
                                        {{ $hostel->type ? 'Male' : 'Female' }}
                                    </span>
                                </td>
                                <td>{{ $hostel->floors_count }}</td>
                                <td>{{ $hostel->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.hostels.edit', $hostel) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.hostels.delete', $hostel) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this hostel?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hostels found. <a href="{{ route('admin.hostels.create') }}">Create the first hostel</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
