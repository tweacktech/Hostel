@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Admin Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.hostels') }}" class="btn btn-sm btn-outline-primary">Manage Hostels</a>
                <a href="{{ route('admin.rooms') }}" class="btn btn-sm btn-outline-secondary">Manage Rooms</a>
                <a href="{{ route('admin.students') }}" class="btn btn-sm btn-outline-info">Manage Students</a>
                <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-warning">View Bookings</a>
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
            <div class="col-md-3 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Hostels</h4>
                        <span>{{$stat['hostels']}}</span>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-dark">
                        <i class="fa fa-building circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Students</h4>
                        <span>{{$stat['users']}}</span>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-theme-2">
                        <i class="fa fa-users circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Rooms</h4>
                        <span>{{$stat['rooms']}}</span>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-secondary">
                        <i class="fa fa-bed circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mx-auto col-xs-6 mb-2 mt-4 p-4">
                <div class="row shadow">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8 p-4 fontsty">
                        <h4>Total Revenue</h4>
                        <span>₦{{number_format($stat['total_revenue'])}}</span>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4 p-3 text-center bg-theme">
                        <i class="fa fa-money circle-icon text-white py-auto fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="containter-fluid my-5">
        <div class="row g-2">
            <div class="col-md-6 px-2">
                <div class="card shadow-sm border-0">
                    <h2 class="card-header bg-light">Recent Students</h2>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Reg Number</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>{{ $user->first_name }} {{$user->surname}}</td>
                                            <td>{{ $user->reg_no }}</td>
                                            <td>
                                                @if($user->isAllocated())
                                                    <span class="badge bg-success">Allocated</span>
                                                @elseif($user->hasActiveBooking())
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-secondary">Not Booked</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('d M, y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 px-2">
                <div class="card shadow-sm border-0">
                    <h2 class="card-header bg-light">Recent Bookings</h2>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Student</th>
                                        <th scope="col">Room</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->user->first_name }} {{ $booking->user->surname }}</td>
                                            <td>{{ $booking->room->full_room_number ?? 'N/A' }}</td>
                                            <td>₦{{ number_format($booking->amount) }}</td>
                                            <td>
                                                @if($booking->status === 'confirmed')
                                                    <span class="badge bg-success">{{ $booking->status_text }}</span>
                                                @elseif($booking->status === 'pending')
                                                    <span class="badge bg-warning">{{ $booking->status_text }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $booking->status_text }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $booking->created_at->format('d M, y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="containter-fluid my-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <h2 class="card-header bg-light">Quick Actions</h2>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.hostels.create') }}" class="btn btn-primary w-100">
                                    <i class="fa fa-plus"></i> Add New Hostel
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.rooms.create') }}" class="btn btn-secondary w-100">
                                    <i class="fa fa-plus"></i> Add New Room
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.bookings') }}" class="btn btn-warning w-100">
                                    <i class="fa fa-list"></i> Manage Bookings
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.students') }}" class="btn btn-info w-100">
                                    <i class="fa fa-users"></i> View All Students
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
