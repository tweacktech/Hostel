@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Rooms</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add New Room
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
            <h5 class="mb-0">All Rooms</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Hostel</th>
                            <th>Floor</th>
                            <th>Room Number</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Gender</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $room)
                            <tr>
                                <td>{{ $room->hostel ? $room->hostel->name : 'N/A' }}</td>
                                <td>{{ $room->floor ? $room->floor->num : 'N/A' }}</td>
                                <td>{{ $room->num }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $room->room_type_text }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $room->location_text }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $room->gender === 'male' ? 'primary' : 'danger' }}">
                                        {{ $room->gender_text }}
                                    </span>
                                </td>
                                <td>₦{{ number_format($room->price) }}</td>
                                <td>
                                    @if($room->is_available)
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Occupied</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.rooms.delete', $room) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this room?')">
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
                                <td colspan="9" class="text-center">No rooms found. <a href="{{ route('admin.rooms.create') }}">Create the first room</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $rooms->links() }}
            </div>
        </div>
    </div>
@endsection
