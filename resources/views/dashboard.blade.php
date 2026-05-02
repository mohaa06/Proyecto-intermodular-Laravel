<x-app-layout>
    <x-slot name="header">
        <h2 class="font-title text-3xl text-brand-dark leading-tight">
            Welcome back, {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- STATS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-brand-primary">
                    <p class="text-brand-dark font-bold uppercase text-xs tracking-wider mb-2">Available Resources</p>
                    <h4 class="text-4xl font-title text-brand-primary">{{ $availableToday }}</h4>
                    <p class="text-gray-500 text-sm mt-1">pitches & courts active</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-brand-accent">
                    <p class="text-brand-dark font-bold uppercase text-xs tracking-wider mb-2">My Total Bookings</p>
                    <h4 class="text-4xl font-title text-brand-text">{{ $userBookings }}</h4>
                    <p class="text-gray-500 text-sm mt-1">reservations made so far</p>
                </div>
                <div class="bg-brand-dark p-6 rounded-2xl shadow-lg border-l-4 border-brand-primary text-white">
                    <p class="font-bold uppercase text-xs tracking-wider mb-2 opacity-80">Next Booking</p>
                    @if($nextBooking)
                        <h4 class="text-xl font-title truncate">{{ $nextBooking->resource->name }}</h4>
                        <p class="text-brand-accent text-sm mt-1">{{ $nextBooking->start_date->format('d/m/Y H:i') }}</p>
                    @else
                        <h4 class="text-xl font-title opacity-60">None upcoming</h4>
                        <p class="text-brand-accent text-sm mt-1">Book your first slot!</p>
                    @endif
                </div>
            </div>

            {{-- HERO CARD --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl">
                <div class="p-8 flex flex-col md:flex-row items-center gap-8">
                    <div class="flex-shrink-0">
                        <img src="{{ asset('imagenes/futbol.png') }}" alt="Soccer"
                             class="w-32 h-32 object-cover rounded-full border-4 border-brand-light shadow-md">
                    </div>
                    <div class="flex-grow text-center md:text-left">
                        <h3 class="text-2xl font-title text-brand-dark mb-2">Ready to play?</h3>
                        <p class="text-gray-600 mb-6 max-w-xl">Choose your sport, pick your time, and make it happen. Our courts are waiting for you.</p>
                        <div class="flex flex-wrap justify-center md:justify-start gap-4">
                            <a href="{{ route('bookings.create') }}"
                               class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-3 px-8 rounded-full transition shadow-md transform hover:-translate-y-1">
                                Book a Pitch
                            </a>
                            <a href="{{ route('bookings.index') }}"
                               class="bg-brand-light hover:bg-gray-200 text-brand-dark font-bold py-3 px-8 rounded-full transition shadow-sm border border-gray-200">
                                My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- UPCOMING BOOKING DETAIL --}}
            @if($nextBooking)
            <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-6">
                <div class="bg-brand-primary/10 p-4 rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Your Next Session</p>
                    <h4 class="text-lg font-bold text-gray-900">{{ $nextBooking->resource->name }}</h4>
                    <p class="text-gray-500 text-sm">{{ $nextBooking->start_date->format('l, d F Y') }} · {{ $nextBooking->start_date->format('H:i') }} – {{ $nextBooking->end_date->format('H:i') }}</p>
                </div>
                <a href="{{ route('bookings.show', $nextBooking) }}"
                   class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-6 rounded-full transition text-sm flex-shrink-0">
                    View Details
                </a>
            </div>
            @endif

            {{-- QUICK INFO --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-[#1F6148] p-8 rounded-2xl flex items-center justify-between group cursor-pointer hover:bg-brand-dark transition shadow-md">
                    <div class="text-white">
                        <h5 class="text-xl font-title mb-1">Weekly Tournaments</h5>
                        <p class="text-sm opacity-80">Check the upcoming dates</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-brand-accent group-hover:translate-x-2 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </div>
                <div class="bg-brand-primary p-8 rounded-2xl flex items-center justify-between group cursor-pointer hover:bg-brand-dark transition shadow-md border-b-4 border-brand-accent">
                    <div class="text-white">
                        <h5 class="text-xl font-title mb-1">Equipment Rental</h5>
                        <p class="text-sm opacity-80">Rackets, balls and more</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white group-hover:translate-x-2 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
