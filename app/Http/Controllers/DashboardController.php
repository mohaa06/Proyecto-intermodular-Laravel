<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'resources' => Resource::count(),
            'reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
        ];

        $topResources = Resource::withCount('reservations')
            ->orderByDesc('reservations_count')
            ->take(5)
            ->get();

        $topUsers = User::withCount('reservations')
            ->orderByDesc('reservations_count')
            ->take(5)
            ->get();

        $popularHours = Reservation::select('start_time', DB::raw('COUNT(*) as total'))
            ->groupBy('start_time')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $latestReservations = Reservation::with(['user', 'resource'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'topResources',
            'topUsers',
            'popularHours',
            'latestReservations'
        ));
    }
}