<x-app-layout>
    <x-slot name="header">
        <h2 class="font-title text-3xl text-brand-dark leading-tight">
            My Booking — Detail
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- BOOKING CARD --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                {{-- Header stripe --}}
                <div class="bg-brand-dark px-8 py-6 flex items-center justify-between">
                    <div>
                        <p class="text-brand-accent text-xs font-bold uppercase tracking-widest mb-1">Booking #{{ $booking->id }}</p>
                        <h3 class="text-white text-2xl font-title">{{ $booking->resource->name }}</h3>
                        <p class="text-white/70 text-sm">{{ $booking->resource->location }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-bold
                        {{ $booking->status === 'confirmed' ? 'bg-green-400 text-green-900' : '' }}
                        {{ $booking->status === 'pending'   ? 'bg-yellow-300 text-yellow-900' : '' }}
                        {{ $booking->status === 'cancelled' ? 'bg-red-400 text-white' : '' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                {{-- Details grid --}}
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Start</p>
                        <p class="text-gray-800 text-lg font-semibold">{{ $booking->start_date->format('d/m/Y') }}</p>
                        <p class="text-brand-primary font-bold text-2xl">{{ $booking->start_date->format('H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">End</p>
                        <p class="text-gray-800 text-lg font-semibold">{{ $booking->end_date->format('d/m/Y') }}</p>
                        <p class="text-brand-primary font-bold text-2xl">{{ $booking->end_date->format('H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Duration</p>
                        <p class="text-gray-700">{{ $booking->start_date->diffForHumans($booking->end_date, true) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Capacity</p>
                        <p class="text-gray-700">{{ $booking->resource->capacity }} people</p>
                    </div>
                    @if($booking->notes)
                    <div class="col-span-2">
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Notes</p>
                        <p class="text-gray-700 bg-brand-light p-3 rounded-lg">{{ $booking->notes }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Booked by</p>
                        <p class="text-gray-700">{{ $booking->user->name }} ({{ $booking->user->email }})</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Reserved on</p>
                        <p class="text-gray-700">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                {{-- QR Code Section --}}
                <div class="border-t border-brand-light px-8 py-6 flex flex-col md:flex-row items-center gap-6">
                    <div class="flex-shrink-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-2 text-center">Booking QR Code</p>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('bookings.show', $booking)) }}"
                             alt="Booking QR Code"
                             class="rounded-xl border-4 border-brand-light shadow-sm w-36 h-36">
                    </div>
                    <div class="flex-grow">
                        <p class="text-sm text-gray-600 mb-4">Show this QR code at the reception to validate your booking.</p>
                        <div class="flex flex-wrap gap-3">
                            <button onclick="window.print()"
                                class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-6 rounded-full transition shadow flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Print / Save PDF
                            </button>
                            @if($booking->status !== 'cancelled')
                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to cancel this booking?')"
                                        class="bg-white border-2 border-red-400 hover:bg-red-50 text-red-600 font-bold py-2 px-6 rounded-full transition flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Cancel Booking
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('bookings.index') }}"
                               class="bg-brand-light hover:bg-gray-200 text-brand-dark font-bold py-2 px-6 rounded-full transition border border-gray-200 flex items-center gap-2">
                                ← Back to My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Print styles --}}
    <style>
        @media print {
            nav, header, .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</x-app-layout>
