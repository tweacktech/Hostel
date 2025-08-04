@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Student Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('reserve') }}" class="btn btn-sm btn-outline-primary">Book Room</a>
                <a href="{{ route('my.room') }}" class="btn btn-sm btn-outline-secondary">My Room</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="containter-fluid">
        <div class="row gx-2">
            <div class="col-md-4 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Payment Status</h4>
                        @if(auth()->user()->payment_status === 'paid')
                            <h6 class="text-success">Paid</h6>
                        @elseif(auth()->user()->payment_status === 'pending')
                            <h6 class="text-warning">Pending</h6>
                        @else
                            <h6 class="text-danger">Expired</h6>
                        @endif
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-dark">
                        <i class="fa fa-credit-card circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Room Status</h4>
                        @if(auth()->user()->isAllocated())
                            <h6 class="text-success">Allocated</h6>
                        @elseif(auth()->user()->hasActiveBooking())
                            <h6 class="text-warning">Pending Allocation</h6>
                        @else
                            <h6 class="text-secondary">Not Booked</h6>
                        @endif
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-theme-2">
                        <i class="fa fa-bed circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Allocation Period</h4>
                        @if(auth()->user()->allocation_start_date && auth()->user()->allocation_end_date)
                            <h6>{{ auth()->user()->allocation_start_date->format('M Y') }} - {{ auth()->user()->allocation_end_date->format('M Y') }}</h6>
                        @else
                            <h6 class="text-secondary">Not Set</h6>
                        @endif
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-secondary">
                        <i class="fa fa-calendar circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(auth()->user()->isAllocated())
        <section class="containter-fluid my-5">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <h2 class="card-header bg-light">My Room Details</h2>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Room Information</h5>
                                    <p><strong>Hostel:</strong> {{ auth()->user()->allocatedRoom->hostel->name ?? 'N/A' }}</p>
                                    <p><strong>Floor:</strong> {{ auth()->user()->allocatedRoom->floor->num ?? 'N/A' }}</p>
                                    <p><strong>Room Number:</strong> {{ auth()->user()->allocatedRoom->num ?? 'N/A' }}</p>
                                    <p><strong>Room Type:</strong> {{ auth()->user()->allocatedRoom->room_type_text ?? 'N/A' }}</p>
                                    <p><strong>Location:</strong> {{ auth()->user()->allocatedRoom->location_text ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5>Allocation Details</h5>
                                    <p><strong>Start Date:</strong> {{ auth()->user()->allocation_start_date ? auth()->user()->allocation_start_date->format('d M Y') : 'N/A' }}</p>
                                    <p><strong>End Date:</strong> {{ auth()->user()->allocation_end_date ? auth()->user()->allocation_end_date->format('d M Y') : 'N/A' }}</p>
                                    <p><strong>Payment Status:</strong>
                                        <span class="badge bg-{{ auth()->user()->payment_status === 'paid' ? 'success' : (auth()->user()->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst(auth()->user()->payment_status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="containter-fluid my-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-8 mx-auto mx-4 col-xs-6 mb-2 mt-4 px-4">
                <div class="row">
                    @if (auth()->user()->isAllocated())
                        <a href="{{ route('my.room') }}">
                            <button class="shadow col-lg-12 col-md-8 col-sm-8 col-8 py-5 fontsty btn bg-theme-2">
                                <h2>View Room Details</h2>
                            </button>
                        </a>
                    @elseif (auth()->user()->hasActiveBooking())
                        <div class="col-lg-12 col-md-8 col-sm-8 col-8 py-5 fontsty">
                            <h2 class="text-warning">Booking Pending Confirmation</h2>
                            <p>Your booking is being processed. You will be notified once confirmed.</p>
                        </div>
                    @else
                        <a href="{{ route('reserve') }}">
                            <button class="shadow col-lg-12 col-md-8 col-sm-8 col-8 py-5 fontsty btn bg-theme">
                                <h2>Book Room Now</h2>
                            </button>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if(auth()->user()->booking)
        <section class="containter-fluid my-5">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <h2 class="card-header bg-light">Recent Booking</h2>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Booking Reference</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Booking Date</th>
                                            <th>Payment Method</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ auth()->user()->booking->ref }}</td>
                                            <td>₦{{ number_format(auth()->user()->booking->amount) }}</td>
                                            <td>
                                                <span class="badge bg-{{ auth()->user()->booking->status === 'confirmed' ? 'success' : (auth()->user()->booking->status === 'pending' ? 'warning' : 'danger') }}">
                                                    {{ auth()->user()->booking->status_text }}
                                                </span>
                                            </td>
                                            <td>{{ auth()->user()->booking->created_at->format('d M Y') }}</td>
                                            <td>{{ ucfirst(auth()->user()->booking->type) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
