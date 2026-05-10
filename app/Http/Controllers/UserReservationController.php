<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class UserReservationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reservation::with('resource')
            ->where('user_id', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('reservation_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('reservation_date', '<=', $request->date_to);
        }

        if ($request->filled('resource')) {
            $query->whereHas('resource', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->resource . '%');
            });
        }

        $reservations = $query
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('user.reservations.index', [
            'reservations' => $reservations,
        ]);
    }

    public function create(): View
    {
        $resources = Resource::where('is_active', true)->orderBy('name')->get();

        return view('user.reservations.create', compact('resources'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        Reservation::create([
            'user_id' => auth()->id(),
            'resource_id' => $request->resource_id,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'players_count' => $request->players_count,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.reservations.index')
            ->with('success', 'Reserva creada correctamente. Pendiente de validación.');
    }

    public function edit(Reservation $reservation): View
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        abort_if(!$reservation->canBeEdited(), 403, 'Esta reserva ya no se puede modificar.');

        $resources = Resource::where('is_active', true)->orderBy('name')->get();

        return view('user.reservations.edit', compact('reservation', 'resources'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        abort_if(!$reservation->canBeEdited(), 403, 'Esta reserva ya no se puede modificar.');

        $reservation->update([
            'resource_id' => $request->resource_id,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'players_count' => $request->players_count,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.reservations.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        abort_if(!$reservation->canBeEdited(), 403, 'Esta reserva ya no se puede cancelar.');

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()
            ->route('user.reservations.index')
            ->with('success', 'Reserva cancelada correctamente.');
    }

    public function downloadPdf(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id() && !auth()->user()->hasRole('admin'), 403);

        $reservation->load(['user', 'resource']);

        $pdf = Pdf::loadView('pdf.reservation-ticket', compact('reservation'));

        return $pdf->download('reserva_' . $reservation->reservation_code . '.pdf');
    }
}