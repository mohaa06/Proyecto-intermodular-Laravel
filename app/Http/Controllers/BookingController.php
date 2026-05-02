<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;

class BookingController extends Controller
{
    /**
     * Display a listing of the user's bookings.
     */
    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with('resource')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create(Request $request)
    {
        $resourceId = $request->query('resource_id');
        $resources = Resource::where('is_active', true)->get();
        $selectedResource = $resourceId ? Resource::find($resourceId) : null;

        return view('bookings.create', compact('resources', 'selectedResource'));
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_date'  => 'required|date|after:now',
            'end_date'    => 'required|date|after:start_date',
            'notes'       => 'nullable|string|max:500',
        ]);

        // Check for scheduling conflicts
        $conflict = Booking::where('resource_id', $validated['resource_id'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                      ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('start_date', '<=', $validated['start_date'])
                            ->where('end_date', '>=', $validated['end_date']);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['error' => 'This pitch is already booked for the selected time slot.'])
                ->withInput();
        }

        $booking = Booking::create([
            'user_id'     => Auth::id(),
            'resource_id' => $validated['resource_id'],
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'notes'       => $validated['notes'],
            'status'      => 'pending',
        ]);

        // Send confirmation email
        try {
            Mail::to(Auth::user()->email)->send(new BookingConfirmationMail($booking));
        } catch (\Exception $e) {
            // Log error but don't stop the user if mail fails
            \Illuminate\Support\Facades\Log::error("Mail failed: " . $e->getMessage());
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking created successfully! Your reservation is pending confirmation.');
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        // Only the owner or admin can see a booking
        if (Auth::id() !== $booking->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $booking->load('resource', 'user');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled successfully.');
    }
}
