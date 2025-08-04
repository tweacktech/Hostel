@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Select hostel</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="container">
        <div class="row px-auto mt-5">
            <div class="card shadow p-3 mt-5 mx-auto text-dark">
                <h3 class="title my-4 pb-2 border-bottom">Reserve Hostel and bed space</h3>
                <div class="row">
                    @foreach ($hostels as $hostel)
                        <div class="col-md-4">
                            <div class="card p-3 mt-5 mx-auto text-dark">
                                <div class="card-head">
                                    <h4>{{ $hostel->name }}</h4>
                                </div>
                                <img class="img-fluid mx-auto img-thumbnail"
                                    src="{{ asset('assets/images/hostel-exterior-1.jpg') }}" style="height: 150px;" />
                                <div class="card-body">
                                    <b>{{ $hostel->floors->count() }}</b> Floors, Type: <b>
                                        @if ($hostel->type == true)
                                            Male
                                        @else
                                            Female
                                        @endif
                                    </b>,
                                    Campus: <b>Main Ifite Campus</b>
                                </div>
                                <div class="card-footer bg-white text-center justify-content-center">
                                    <button class="btn bg-theme btn-lg text-white select-hostel"
                                        data-id="{{ $hostel->id }}" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        Select {{ $hostel->name }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Reserve room and space in <b id="hosName"></b>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('checkout.card') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Floor</label>
                                    <select class="form-select" aria-label="Select Floor" name="floor" id="floorSelect">
                                        <option value="">Select Floor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Room</label>
                                    <select class="form-select" aria-label="Select Room" name="room" id="roomSelect">
                                        <option value="">Select Room</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Payment Option</label>
                                    <select class="form-select" aria-label="Select Payment" name="type">
                                        <option value="card">Card Payment</option>
                                        <option value="cash">Cash Payment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Room Details</label>
                                    <div id="roomDetails" class="form-control-plaintext">
                                        <small class="text-muted">Select a room to see details</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info" id="roomInfo" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Price:</strong> <span id="roomPrice">₦0</span></p>
                                    <p><strong>Room Type:</strong> <span id="roomType">-</span></p>
                                    <p><strong>Location:</strong> <span id="roomLocation">-</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Availability:</strong> <span id="roomAvailability">-</span></p>
                                    <p><strong>Gender:</strong> <span id="roomGender">-</span></p>
                                    <p><strong>Status:</strong> <span id="roomStatus">-</span></p>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="make-payment" disabled class="btn bg-theme text-white">Make Payment</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function getFloor(floor) {
            switch (parseInt(floor)) {
                case 1:
                    return 'Ground';
                    break;
                case 2:
                    return 'First';
                    break;
                case 3:
                    return 'Second';
                    break;
                case 4:
                    return 'Third';
                    break;
                case 5:
                    return 'Fourth';
                    break;
                default:
                    return 'Gnd';
                    break;
            }
        }

        $('.select-hostel').on('click', function() {
            let id = $(this).data('id');

            $.ajax({
                url: "hostel/" + id,
                type: "GET",
                success: function(hostel) {
                    $("#hosName").text(hostel.hostel.name);
                    let floor = 1;
                    $('#roomSelect').empty();
                    $('#floorSelect').html('');
                    $('#roomInfo').hide();
                    $('#make-payment').attr('disabled', 'disabled');
                    $('#floorSelect').append('<option value="">Select floor</option>')

                    for (let i = 1; i <= (hostel.floors.length); i++) {
                        floor = getFloor(i)
                        $('#floorSelect').append('<option value="' + hostel.floors[parseInt(i - 1)].id + '">' + floor + ' floor</option>')
                    }
                },
                error: function(e) {
                    console.log(e);
                }
            });
        });

        $('#floorSelect').on('change', function() {
            var floorId = $(this).val();
            if (floorId) {
                $.ajax({
                    url: '/floor/' + floorId,
                    type: "GET",
                    dataType: "json",
                    success: function(rooms) {
                        if (rooms && rooms.length > 0) {
                            $('#roomSelect').empty();
                            $('#roomInfo').hide();
                            $('#make-payment').attr('disabled', 'disabled');
                            $('#roomSelect').append('<option value="">Select Room</option>');

                                                        $.each(rooms, function(key, room) {
                                let availabilityText = room.is_available ? '✅ Available' : '❌ Occupied';
                                let disabled = room.is_available ? '' : 'disabled';

                                $('#roomSelect').append('<option value="' + room.id + '" ' + disabled + '>' +
                                    room.num + ' - ' + availabilityText + '</option>');
                            });
                        } else {
                            $('#roomSelect').empty();
                            $('#roomSelect').append('<option value="">No rooms available</option>');
                        }
                    }
                });
            } else {
                $('#roomSelect').empty();
                $('#roomSelect').append('<option value="">Select Room</option>');
                $('#roomInfo').hide();
            }
        });

        $('#roomSelect').on('change', function() {
            var roomId = $(this).val();
            if (roomId) {
                $.ajax({
                    url: '/room/' + roomId,
                    type: "GET",
                    dataType: "json",
                    success: function(room) {
                        if (room) {
                            // Update room details
                            $('#roomPrice').text('₦' + room.price.toLocaleString());
                            $('#roomType').text(room.room_type.charAt(0).toUpperCase() + room.room_type.slice(1));
                            $('#roomLocation').text(room.location.charAt(0).toUpperCase() + room.location.slice(1));
                            $('#roomGender').text(room.gender.charAt(0).toUpperCase() + room.gender.slice(1));

                            // Set availability and status
                            if (room.is_available) {
                                $('#roomAvailability').html('<span class="badge bg-success">Available</span>');
                                $('#roomStatus').html('<span class="text-success">Ready for booking</span>');
                                $('#make-payment').removeAttr('disabled');
                            } else {
                                $('#roomAvailability').html('<span class="badge bg-danger">Occupied</span>');
                                $('#roomStatus').html('<span class="text-danger">Not available for booking</span>');
                                $('#make-payment').attr('disabled', 'disabled');
                            }

                            $('#roomInfo').show();
                        }
                    },
                    error: function() {
                        $('#roomInfo').hide();
                        $('#make-payment').attr('disabled', 'disabled');
                    }
                });
            } else {
                $('#roomInfo').hide();
                $('#make-payment').attr('disabled', 'disabled');
            }
        });

        $('#make-payment').on('click', function() {
            let type = $('select[name=type]').val();
            let room = $('select[name=room]').val();

            if (!room) {
                alert('Please select a room first');
                return;
            }

            window.location.assign('checkout?type=' + type + '&room=' + room);
        });
    </script>
@endsection
