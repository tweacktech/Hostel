<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Floor;
use App\Models\Hostel;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function show()
    {
        $stat['hostels'] = Hostel::count();
        $stat['users'] = User::where('role', 'student')->count();
        $stat['rooms'] = Room::count();
        $stat['bookings'] = Booking::count();
        $stat['total_revenue'] = Booking::where('status', 'confirmed')->sum('amount');
        $stat['pending_bookings'] = Booking::where('status', 'pending')->count();

        $bookings = Booking::with(['user', 'room'])->latest()->take(10)->get();
        $users = User::where('role', 'student')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stat', 'bookings', 'users'));
    }

    public function hostels()
    {
        $hostels = Hostel::withCount('floors')->get();

        return view('admin.hostels', compact('hostels'));
    }

    public function createHostel()
    {
        return view('admin.hostels.create');
    }

    public function storeHostel(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'type' => 'required|boolean',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/hostels'), $imageName);
            $data['image'] = 'images/hostels/'.$imageName;
        }

        Hostel::create($data);

        return redirect()->route('admin.hostels')->with('success', 'Hostel created successfully');
    }

    public function editHostel(Hostel $hostel)
    {
        return view('admin.hostels.edit', compact('hostel'));
    }

    public function updateHostel(Request $request, Hostel $hostel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'type' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/hostels'), $imageName);
            $data['image'] = 'images/hostels/'.$imageName;
        }

        $hostel->update($data);

        return redirect()->route('admin.hostels')->with('success', 'Hostel updated successfully');
    }

    public function deleteHostel(Hostel $hostel)
    {
        $hostel->delete();

        return redirect()->route('admin.hostels')->with('success', 'Hostel deleted successfully');
    }

    public function rooms()
    {
        $rooms = Room::with(['floor.hostel'])->simplePaginate(15);

        return view('admin.rooms', compact('rooms'));
    }

    public function createRoom()
    {
        $hostels = Hostel::all();

        return view('admin.rooms.create', compact('hostels'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'floor_id' => 'required|exists:floors,id',
            'num' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'room_type' => 'required|in:room,chalet',
            'location' => 'required|in:inner,outer',
            'gender' => 'required|in:male,female',
            'is_available' => 'boolean',
        ]);

        $data = $request->all();
        $data['is_available'] = $request->has('is_available');

        Room::create($data);

        return redirect()->route('admin.rooms')->with('success', 'Room created successfully');
    }

    public function editRoom(Room $room)
    {
        $hostels = Hostel::all();

        return view('admin.rooms.edit', compact('room', 'hostels'));
    }

    public function updateRoom(Request $request, Room $room)
    {
        $request->validate([
            'floor_id' => 'required|exists:floors,id',
            'num' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'room_type' => 'required|in:room,chalet',
            'location' => 'required|in:inner,outer',
            'gender' => 'required|in:male,female',
            'is_available' => 'boolean',
        ]);

        $data = $request->all();
        $data['is_available'] = $request->has('is_available');

        $room->update($data);

        return redirect()->route('admin.rooms')->with('success', 'Room updated successfully');
    }

    public function deleteRoom(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms')->with('success', 'Room deleted successfully');
    }

    public function students()
    {
        $students = User::where('role', 'student')->with(['allocatedRoom', 'booking'])->SimplePaginate(15);

        return view('admin.students', compact('students'));
    }

    public function editStudent(User $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function updateStudent(Request $request, User $student)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$student->id,
            'phone' => 'required|string|max:20',
            'reg_no' => 'required|string|unique:users,reg_no,'.$student->id,
            'department' => 'required|string|max:255',
            'campus' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'payment_status' => 'required|in:pending,paid,expired',
        ]);

        $student->update($request->all());

        return redirect()->route('admin.students')->with('success', 'Student updated successfully');
    }

    public function deleteStudent(User $student)
    {
        $student->delete();

        return redirect()->route('admin.students')->with('success', 'Student deleted successfully');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'room.floor.hostel'])->latest()->simplePaginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    public function confirmBooking(Booking $booking)
    {
        $booking->update([
            'status' => 'confirmed',
            'confirmed' => true,
        ]);

        // Allocate room to user
        $booking->user->update([
            'allocated_room_id' => $booking->room_id,
            'allocated_space_id' => $booking->space_id,
            'allocation_start_date' => $booking->booking_start_date,
            'allocation_end_date' => $booking->booking_end_date,
            'payment_status' => 'paid',
        ]);

        // Update room availability
        $booking->room->update(['is_available' => false]);

        return redirect()->route('admin.bookings')->with('success', 'Booking confirmed successfully');
    }

    public function cancelBooking(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings')->with('success', 'Booking cancelled successfully');
    }

    // public function getFloors(Request $request)
    // {
    //     $floors = Floor::where('hostel_id', $request->hostel_id)->get();
    //     return response()->json($floors);
    // }
    public function getFloors(Request $request)
    {
        try {
            $hostelId = $request->get('hostel_id');

            if (!$hostelId) {
                return response()->json([
                    'error' => 'Hostel ID is required',
                ], 400);
            }

            $floors = Floor::where('hostel_id', $hostelId)
                          ->orderBy('num')
                          ->get(['id', 'num', 'hostel_id']);

            return response()->json($floors);
        } catch (\Exception $e) {
            \Log::error('Error fetching floors: '.$e->getMessage());

            return response()->json([
                'error' => 'Failed to fetch floors',
            ], 500);
        }
    }
}
