@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Bookings</h1>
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
            <h5 class="mb-0">All Bookings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Room</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Booking Period</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->user->first_name }} {{ $booking->user->surname }}</strong><br>
                                    <small class="text-muted">{{ $booking->user->reg_no }}</small>
                                </td>
                                                                            <td>
                                                <strong>{{ $booking->room ? $booking->room->full_room_number : 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $booking->room ? ($booking->room->room_type_text . ' - ' . $booking->room->location_text) : 'N/A' }}</small>
                                            </td>
                                <td>₦{{ number_format($booking->amount) }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($booking->type) }}</span>
                                </td>
                                <td>
                                    @if($booking->status === 'confirmed')
                                        <span class="badge bg-success">{{ $booking->status_text }}</span>
                                    @elseif($booking->status === 'pending')
                                        <span class="badge bg-warning">{{ $booking->status_text }}</span>
                                    @elseif($booking->status === 'cancelled')
                                        <span class="badge bg-danger">{{ $booking->status_text }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $booking->status_text }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $booking->booking_start_date->format('d M Y') }} - {{ $booking->booking_end_date->format('d M Y') }}
                                </td>
                                <td>{{ $booking->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @if($booking->status === 'pending')
                                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirm this booking?')">
                                                    <i class="fa fa-check"></i> Confirm
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this booking?')">
                                                    <i class="fa fa-times"></i> Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">No actions available</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $bookings->links() }}
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4>{{ $bookings->where('status', 'confirmed')->count() }}</h4>
                    <p class="mb-0">Confirmed Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4>{{ $bookings->where('status', 'pending')->count() }}</h4>
                    <p class="mb-0">Pending Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h4>{{ $bookings->where('status', 'cancelled')->count() }}</h4>
                    <p class="mb-0">Cancelled Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h4>₦{{ number_format($bookings->where('status', 'confirmed')->sum('amount')) }}</h4>
                    <p class="mb-0">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
@endsection
