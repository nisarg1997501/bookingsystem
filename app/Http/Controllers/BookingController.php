<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    function index(Request $request)
    {
        $bookings = auth()->user()->bookings()
            ->orderBy('booking_date', 'desc')
            ->paginate(15);

        return view('bookings.index', compact('bookings'));
    }
    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_type' => 'required|in:full_day,half_day,custom',
        ];

        if ($request->booking_type === 'half_day') {
            $rules['booking_slot'] = 'required|in:first_half,second_half';
        }

        if ($request->booking_type === 'custom') {
            $rules['booking_from'] = 'required|date_format:H:i';
            $rules['booking_to'] = 'required|date_format:H:i|after:booking_from';
        }

        $validated = $request->validate($rules);

        // Use database transaction for consistency
        try {
            DB::beginTransaction();

            // Check for overlaps
            $hasOverlap = Booking::checkOverlap(
                $validated['booking_date'],
                $validated['booking_type'],
                $validated['booking_slot'] ?? null,
                $validated['booking_from'] ?? null,
                $validated['booking_to'] ?? null
            );

            if ($hasOverlap) {
                DB::rollBack();
                return back()->withErrors([
                    'booking_date' => 'This time slot is already booked or overlaps with an existing booking.'
                ])->withInput();
            }

            // Create booking
            Booking::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'booking_date' => $validated['booking_date'],
                'booking_type' => $validated['booking_type'],
                'booking_slot' => $validated['booking_slot'] ?? null,
                'booking_from' => $validated['booking_from'] ?? null,
                'booking_to' => $validated['booking_to'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('bookings.index')
                ->with('success', 'Booking created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'An error occurred while creating the booking. Please try again.'
            ])->withInput();
        }
    }
}
