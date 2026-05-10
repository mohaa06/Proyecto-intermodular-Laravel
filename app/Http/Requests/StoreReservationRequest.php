<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use App\Models\Resource;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'resource_id' => ['required', 'exists:resources,id'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'players_count' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $resource = Resource::find($this->resource_id);

            if (!$resource || !$resource->is_active) {
                $validator->errors()->add('resource_id', 'El recurso seleccionado no está disponible.');
                return;
            }

            if ($this->players_count > $resource->capacity) {
                $validator->errors()->add('players_count', 'El número de jugadores supera la capacidad de la pista.');
            }

            if ($this->start_time < substr($resource->open_time, 0, 5) || $this->end_time > substr($resource->close_time, 0, 5)) {
                $validator->errors()->add('start_time', 'La reserva está fuera del horario permitido.');
            }

            $hasConflict = Reservation::query()
                ->where('resource_id', $this->resource_id)
                ->where('reservation_date', $this->reservation_date)
                ->whereIn('status', ['pending', 'approved'])
                ->where(function ($query) {
                    $query->where('start_time', '<', $this->end_time)
                          ->where('end_time', '>', $this->start_time);
                })
                ->exists();

            if ($hasConflict) {
                $validator->errors()->add('start_time', 'Ya existe una reserva en conflicto con ese horario.');
            }

            $activeReservationsCount = Reservation::query()
                ->where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('reservation_date', '>=', now()->toDateString())
                ->count();

            if ($activeReservationsCount >= 5) {
                $validator->errors()->add('resource_id', 'Has alcanzado el límite de reservas activas permitidas.');
            }
        });
    }
}