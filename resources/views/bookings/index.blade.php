<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Bookings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="modern-container">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6 border-b border-brand-light pb-4">
                <h3 class="text-2xl font-title text-brand-dark">Your reservations</h3>
                <a href="{{ route('bookings.create') }}" class="btn btn--primary">New Booking</a>
            </div>

            <div class="modern-grid" style="grid-template-columns: repeat(1, 1fr);">
                @forelse($bookings as $booking)
                    <div class="modern-card" style="margin-bottom:.75rem;">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <strong>{{ $booking->resource->name }}</strong>
                                <span class="modern-chip chip--success" style="margin-left:6px;">{{ strtoupper(substr($booking->status,0,1)) }}{{ substr($booking->status,1) }}</span>
                            </div>
                            <span class="text-sm text-gray-600">{{ $booking->start_date->format('d/m/Y H:i') }} - {{ $booking->end_date->format('H:i') }}</span>
                        </div>
                        <div class="mt-2 text-sm text-gray-700">{{ $booking->notes ?? '' }}</div>
                        <div class="mt-3 flex items-center justify-end gap-2">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn--ghost">View</a>
                            @if($booking->status !== 'cancelled')
                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn--ghost" onclick="return confirm('Cancel this booking?')">Cancel</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="modern-card">You don't have any bookings yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
