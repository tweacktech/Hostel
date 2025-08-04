<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function initialize(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'space_id' => 'nullable|exists:spaces,id',
            'amount' => 'required|numeric|min:1000'
        ]);

        $room = Room::findOrFail($request->room_id);

        // Check if room is available
        if (!$room->is_available) {
            return response()->json(['error' => 'Room is not available'], 400);
        }

        // Create booking record
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'space_id' => $request->space_id,
            'ref' => 'BK-' . Str::random(10),
            'type' => 'paystack',
            'status' => 'pending',
            'amount' => $request->amount,
            'booking_start_date' => now(),
            'booking_end_date' => now()->addYear(), // 1 year duration
            'confirmed' => false
        ]);

        // Initialize Paystack payment
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'email' => auth()->user()->email,
            'amount' => $request->amount * 100, // Convert to kobo
            'reference' => $booking->ref,
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'booking_id' => $booking->id,
                'room_id' => $request->room_id,
                'user_id' => auth()->id()
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return response()->json([
                'authorization_url' => $data['data']['authorization_url'],
                'reference' => $booking->ref
            ]);
        }

        return response()->json(['error' => 'Payment initialization failed'], 500);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'reference' => 'required|string'
        ]);

        $booking = Booking::where('ref', $request->reference)->first();

        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }

        // Verify payment with Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get('https://api.paystack.co/transaction/verify/' . $request->reference);

        if ($response->successful()) {
            $data = $response->json();

            if ($data['data']['status'] === 'success') {
                // Update booking status
                $booking->update([
                    'status' => 'confirmed',
                    'confirmed' => true,
                    'paystack_reference' => $data['data']['reference']
                ]);

                // Allocate room to user
                $booking->user->update([
                    'allocated_room_id' => $booking->room_id,
                    'allocated_space_id' => $booking->space_id,
                    'allocation_start_date' => $booking->booking_start_date,
                    'allocation_end_date' => $booking->booking_end_date,
                    'payment_status' => 'paid'
                ]);

                // Update room availability
                $booking->room->update(['is_available' => false]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment verified and room allocated successfully'
                ]);
            }
        }

        return response()->json(['error' => 'Payment verification failed'], 400);
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return redirect()->route('dashboard')->with('error', 'Payment verification failed');
        }

        $booking = Booking::where('ref', $reference)->first();

        if (!$booking) {
            return redirect()->route('dashboard')->with('error', 'Booking not found');
        }

        // Verify payment
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get('https://api.paystack.co/transaction/verify/' . $reference);

        if ($response->successful()) {
            $data = $response->json();

            if ($data['data']['status'] === 'success') {
                // Update booking status
                $booking->update([
                    'status' => 'confirmed',
                    'confirmed' => true,
                    'paystack_reference' => $data['data']['reference']
                ]);

                // Allocate room to user
                $booking->user->update([
                    'allocated_room_id' => $booking->room_id,
                    'allocated_space_id' => $booking->space_id,
                    'allocation_start_date' => $booking->booking_start_date,
                    'allocation_end_date' => $booking->booking_end_date,
                    'payment_status' => 'paid'
                ]);

                // Update room availability
                $booking->room->update(['is_available' => false]);

                return redirect()->route('dashboard')->with('success', 'Payment successful! Your room has been allocated.');
            }
        }

        return redirect()->route('dashboard')->with('error', 'Payment verification failed');
    }
}
