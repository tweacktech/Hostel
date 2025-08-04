@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Students</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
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
            <h5 class="mb-0">All Students</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Reg Number</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Gender</th>
                            <th>Payment Status</th>
                            <th>Room Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $student->first_name }} {{ $student->surname }}</td>
                                <td>{{ $student->reg_no }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->department }}</td>
                                <td>
                                    <span class="badge bg-{{ $student->gender === 'male' ? 'primary' : 'danger' }}">
                                        {{ ucfirst($student->gender) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $student->payment_status === 'paid' ? 'success' : ($student->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($student->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($student->isAllocated())
                                        <span class="badge bg-success">Allocated</span>
                                        <br><small>{{ $student->allocatedRoom->full_room_number ?? 'N/A' }}</small>
                                    @elseif($student->hasActiveBooking())
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">Not Booked</span>
                                    @endif
                                </td>
                                <td>{{ $student->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.students.delete', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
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
                                <td colspan="9" class="text-center">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $students->links() }}
            </div>
        </div>
    </div>
@endsection
