<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $activeReservationsCount = Reservation::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        $pastReservationsCount = Reservation::where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereDate('reservation_date', '<', now()->toDateString())
                    ->orWhereIn('status', ['cancelled', 'rejected']);
            })
            ->count();

        $resourcesCount = Resource::where('is_active', true)->count();

        $activeReservations = Reservation::with('resource')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('reservation_date', '>=', now()->toDateString())
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->get();

        $pastReservations = Reservation::with('resource')
            ->where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereDate('reservation_date', '<', now()->toDateString())
                    ->orWhereIn('status', ['cancelled', 'rejected']);
            })
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        return view('user.dashboard', compact(
            'activeReservationsCount',
            'pastReservationsCount',
            'resourcesCount',
            'activeReservations',
            'pastReservations'
        ));
    }

    public function availability(): View
    {
        $resources = Resource::with(['reservations' => function ($query) {
            $query->with('user')
                ->whereDate('reservation_date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('reservation_date')
                ->orderBy('start_time');
        }])->where('is_active', true)->get();

        return view('user.availability', compact('resources'));
    }
}