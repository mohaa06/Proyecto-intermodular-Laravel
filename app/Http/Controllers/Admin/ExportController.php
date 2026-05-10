<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function reservationsCsv(Request $request): StreamedResponse
    {
        $fileName = 'reservas_' . now()->format('Ymd_His') . '.csv';

        $reservations = Reservation::with(['user', 'resource'])
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->streamDownload(function () use ($reservations) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Code',
                'User',
                'Email',
                'Resource',
                'Date',
                'Start Time',
                'End Time',
                'Players',
                'Status',
                'Notes',
            ]);

            foreach ($reservations as $reservation) {
                fputcsv($file, [
                    $reservation->reservation_code,
                    $reservation->user->name,
                    $reservation->user->email,
                    $reservation->resource->name,
                    $reservation->reservation_date->format('Y-m-d'),
                    $reservation->start_time,
                    $reservation->end_time,
                    $reservation->players_count,
                    $reservation->status,
                    $reservation->notes,
                ]);
            }

            fclose($file);
        }, $fileName, $headers);
    }

    public function reservationsPdf()
    {
        $reservations = Reservation::with(['user', 'resource'])
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        $pdf = Pdf::loadView('pdf.reservations-report', compact('reservations'));

        return $pdf->download('reservas_' . now()->format('Ymd_His') . '.pdf');
    }
}