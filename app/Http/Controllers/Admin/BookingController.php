<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display ALL bookings for the admin panel.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'resource'])->orderBy('created_at', 'desc');

        // Filter by status if requested
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by resource if requested
        if ($request->filled('resource_id')) {
            $query->where('resource_id', $request->resource_id);
        }

        $bookings = $query->paginate(15);
        $resources = \App\Models\Resource::all();

        return view('admin.bookings.index', compact('bookings', 'resources'));
    }

    /**
     * Confirm a pending booking.
     */
    public function confirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking confirmed successfully.');
    }

    /**
     * Cancel any booking as admin.
     */
    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }
}
