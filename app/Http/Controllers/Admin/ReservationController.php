<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reservation::with(['user', 'resource']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('resource_id')) {
            $query->where('resource_id', $request->resource_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->date);
        }

        $reservations = $query
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->paginate(12)
            ->withQueryString();

        $resources = Resource::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('admin.reservations.index', compact('reservations', 'resources', 'users'));
    }

    public function create(): View
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['user', 'resource']);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation): View
    {
        $resources = Resource::where('is_active', true)->orderBy('name')->get();

        return view('admin.reservations.edit', compact('reservation', 'resources'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update([
            'resource_id' => $request->resource_id,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'players_count' => $request->players_count,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }

    public function approve(Reservation $reservation): RedirectResponse
    {
        $reservation->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejected_at' => null,
        ]);

        return back()->with('success', 'Reserva aprobada correctamente.');
    }

    public function reject(Reservation $reservation): RedirectResponse
    {
        $reservation->update([
            'status' => 'rejected',
            'rejected_at' => now(),
        ]);

        return back()->with('success', 'Reserva rechazada correctamente.');
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Reserva cancelada correctamente.');
    }
}