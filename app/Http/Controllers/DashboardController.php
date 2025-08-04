<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hostel;
use App\Models\Room;
use Illuminate\Http\Request;
use Nette\Utils\Random;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:student');
    }

    public function floor(int $floor)
    {
        switch ($floor) {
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
                return 'Ground';
                break;
        }
    }

    public function show()
    {
        $user = auth()->user();

        // Get user's booking and allocation status
        $booking = $user->booking;
        $allocatedRoom = $user->allocatedRoom;

        return view('dashboard', compact('booking', 'allocatedRoom'));
    }

    public function reserve()
    {
        $user = auth()->user();

        // Check if user already has an active booking or allocation
        if ($user->hasActiveBooking() || $user->isAllocated()) {
            return redirect()->route('dashboard')->with('error', 'You already have an active booking or room allocation.');
        }

        $hostels = Hostel::where('type', $user->gender === 'male' ? 1 : 0)->get();
        return view('reserve', compact('hostels'));
    }

        public function checkout()
    {
        $user = auth()->user();

        // Check if user already has an active booking or allocation
        if ($user->hasActiveBooking() || $user->isAllocated()) {
            return redirect()->route('dashboard')->with('error', 'You already have an active booking or room allocation.');
        }

        $type = request()->type ?? 'card';
        $room = Room::with(['floor.hostel'])->findOrFail(request()->room);

        // Check if room is available and matches user's gender
        if (!$room->is_available) {
            return redirect()->route('reserve')->with('error', 'This room is no longer available for booking.');
        }

        if ($room->gender !== $user->gender) {
            return redirect()->route('reserve')->with('error', 'This room is not available for your gender.');
        }

        return view('checkout', compact('type', 'room'));
    }

    public function pop(Request $request)
    {
        $user = auth()->user();

        // Check if user already has an active booking or allocation
        if ($user->hasActiveBooking() || $user->isAllocated()) {
            return redirect()->route('dashboard')->with('error', 'You already have an active booking or room allocation.');
        }

        $request->validate([
            'room' => 'required|exists:rooms,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $room = Room::findOrFail($request->room);

        // Check if room is available
        if (!$room->is_available) {
            return redirect()->route('reserve')->with('error', 'This room is no longer available.');
        }

        if ($request->hasFile('image')) {
            $file = request()->file('image');
            $file->store('pop', ['disk' => 'public']);
            $image = url('storage/pop') . '/' . $file->hashName();
        }

        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->room_id = $request->room;
        $booking->ref = 'BK-' . Random::generate(10, '0-9a-f');
        $booking->pop = $image;
        $booking->type = 'cash';
        $booking->status = 'pending';
        $booking->amount = $room->price;
        $booking->booking_start_date = now();
        $booking->booking_end_date = now()->addYear();
        $booking->confirmed = false;
        $booking->save();

        return redirect()->route('dashboard')->with('success', 'Booking submitted successfully. Admin will confirm payment and approve as soon as possible.');
    }

    public function card(Request $request)
    {
        try {
        $user = auth()->user();

        // Check if user already has an active booking or allocation
        if ($user->hasActiveBooking() || $user->isAllocated()) {
            return redirect()->route('dashboard')->with('error', 'You already have an active booking or room allocation.');
        }

        $request->validate([
            'room' => 'required|exists:rooms,id'
        ]);

        $room = Room::findOrFail($request->room);

        // Check if room is available
        if (!$room->is_available) {
            return redirect()->route('reserve')->with('error', 'This room is no longer available.');
        }

        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->room_id = $request->room;
        $booking->ref = 'BK-' . Random::generate(10, '0-9a-f');
        $booking->type = 'card';
        $booking->status = 'pending';
        $booking->amount = $room->price;
        $booking->booking_start_date = now();
        $booking->booking_end_date = now()->addYear();
        $booking->confirmed = false;
        $booking->save();

            return redirect()->route('dashboard')->with('success', 'Booking submitted successfully. Admin will confirm payment and approve as soon as possible.');
        } catch (\Exception $e) {
            Log::error('Card payment error: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'An error occurred while processing your request. Please try again.');
        }
    }

    public function myRoom()
    {
        $user = auth()->user();
        $booking = $user->booking;
        $allocatedRoom = $user->allocatedRoom;

        return view('room', compact('booking', 'allocatedRoom'));
    }
}
