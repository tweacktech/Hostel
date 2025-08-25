@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Add New Room</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.rooms') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-arrow-left"></i> Back to Rooms
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0">Room Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.rooms.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hostel_id" class="form-label">Hostel *</label>
                            <select class="form-select @error('hostel_id') is-invalid @enderror" id="hostel_id" name="hostel_id" required>
                                <option value="">Select Hostel</option>
                                @foreach($hostels as $hostel)
                                    <option value="{{ $hostel->id }}" {{ old('hostel_id') == $hostel->id ? 'selected' : '' }}>
                                        {{ $hostel->name }} ({{ $hostel->type ? 'Male' : 'Female' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('hostel_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="floor_id" class="form-label">Floor *</label>
                            <select class="form-select @error('floor_id') is-invalid @enderror" id="floor_id" name="floor_id">
                                <option value="">Select Floor</option>
                            </select>
                            @error('floor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="num" class="form-label">Room Number *</label>
                            <input type="number" class="form-control @error('num') is-invalid @enderror" id="num" name="num" value="{{ old('num') }}" min="1" required>
                            @error('num')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price" class="form-label">Price (₦) *</label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', 10000) }}" min="1000" step="100" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="room_type" class="form-label">Room Type *</label>
                            <select class="form-select @error('room_type') is-invalid @enderror" id="room_type" name="room_type" required>
                                <option value="">Select Type</option>
                                <option value="room" {{ old('room_type') == 'room' ? 'selected' : '' }}>Room</option>
                                <option value="chalet" {{ old('room_type') == 'chalet' ? 'selected' : '' }}>Chalet</option>
                            </select>
                            @error('room_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="location" class="form-label">Location *</label>
                            <select class="form-select @error('location') is-invalid @enderror" id="location" name="location" required>
                                <option value="">Select Location</option>
                                <option value="inner" {{ old('location') == 'inner' ? 'selected' : '' }}>Inner</option>
                                <option value="outer" {{ old('location') == 'outer' ? 'selected' : '' }}>Outer</option>
                            </select>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender *</label>
                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="is_available" class="form-label">Availability</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_available">
                                    Available for booking
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.rooms') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Room</button>
                </div>
            </form>
        </div>
    </div>

    @endsection

@section('js')
<script>
    document.getElementById('hostel_id').addEventListener('change', function() {
        const hostelId = this.value;
        const floorSelect = document.getElementById('floor_id');

        // Clear current options
        floorSelect.innerHTML = '<option value="">Select Floor</option>';

        if (hostelId) {
            console.log('Fetching floors for hostel ID:', hostelId);
            // Fetch floors for selected hostel
            fetch(`/admin/floors?hostel_id=${hostelId}`, {
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received data:', data);
                    if (data.error) {
                        console.error('Server error:', data.error);
                        return;
                    }

                    data.forEach(floor => {
                        const option = document.createElement('option');
                        option.value = floor.id;
                        option.textContent = `Floor ${floor.num}`;
                        floorSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching floors:', error);
                    // Optionally show user-friendly error message
                    floorSelect.innerHTML = '<option value="">Error loading floors</option>';
                });
        }
    });
</script>
@endsection
