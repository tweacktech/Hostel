@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">My Profile</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fa fa-edit"></i> Edit Profile
                </a>
                <a href="{{ route('profile.change-password') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-key"></i> Change Password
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

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($user->passport && file_exists(public_path($user->passport)))
                            <img src="{{ asset($user->passport) }}" alt="Profile Photo"
                                 class="rounded-circle img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center"
                                 style="width: 150px; height: 150px;">
                                <i class="fa fa-user fa-3x text-white"></i>
                            </div>
                        @endif
                    </div>

                    <h4>{{ $user->first_name }} {{ $user->surname }}</h4>
                    <p class="text-muted">{{ ucfirst($user->role) }}</p>

                    <div class="mt-3">
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }} fs-6">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Upload Photo Form -->
            <div class="card shadow-sm mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Update Profile Photo</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.upload-photo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <input type="file" class="form-control" name="photo" accept="image/*" required>
                            <div class="form-text">Max size: 2MB. Supported formats: JPEG, PNG, JPG, GIF</div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="fa fa-upload"></i> Upload Photo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>First Name:</strong> {{ $user->first_name }}</p>
                            <p><strong>Surname:</strong> {{ $user->surname }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Phone:</strong> {{ $user->phone }}</p>
                            <p><strong>Registration Number:</strong> {{ $user->reg_no }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Department:</strong> {{ $user->department }}</p>
                            <p><strong>Campus:</strong> {{ ucfirst($user->campus) }}</p>
                            <p><strong>Gender:</strong> {{ ucfirst($user->gender) }}</p>
                            <p><strong>State of Origin:</strong> {{ $user->state_of_origin ?? 'Not specified' }}</p>
                            <p><strong>Address:</strong> {{ $user->address ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Next of Kin Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $user->next_of_kin_name ?? 'Not specified' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Phone:</strong> {{ $user->next_of_kin_phone ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($user->role === 'student')
                <div class="card shadow-sm mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Room Allocation Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Payment Status:</strong>
                                    <span class="badge bg-{{ $user->payment_status === 'paid' ? 'success' : ($user->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($user->payment_status) }}
                                    </span>
                                </p>
                                <p><strong>Room Allocation:</strong>
                                    @if($user->isAllocated())
                                        <span class="badge bg-success">Allocated</span>
                                    @elseif($user->hasActiveBooking())
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">Not Allocated</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                @if($user->allocated_room_id)
                                    <p><strong>Allocated Room:</strong> {{ $user->allocatedRoom->full_room_number ?? 'N/A' }}</p>
                                    <p><strong>Allocation Period:</strong>
                                        {{ $user->allocation_start_date ? $user->allocation_start_date->format('d M Y') : 'N/A' }} -
                                        {{ $user->allocation_end_date ? $user->allocation_end_date->format('d M Y') : 'N/A' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card shadow-sm mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Member Since:</strong> {{ $user->created_at->format('d M Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Email Verified:</strong>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-warning">Not Verified</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
