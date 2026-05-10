<x-app-layout>
    <x-slot name="header">
        <h2 class="font-title text-3xl text-brand-dark leading-tight">
            All Bookings — Admin Panel
        </h2>
        <div style="position: absolute; right: 20px; top: 16px;">
            <a href="{{ route('admin.bookings.export') }}" class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-6 rounded-full shadow-md">Export CSV</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Filter by Status</label>
                        <select name="status" class="border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary text-sm">
                            <option value="">All statuses</option>
                            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-brand-dark mb-1">Filter by Resource</label>
                        <select name="resource_id" class="border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary text-sm">
                            <option value="">All resources</option>
                            @foreach($resources as $resource)
                                <option value="{{ $resource->id }}" {{ request('resource_id') == $resource->id ? 'selected' : '' }}>
                                    {{ $resource->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-6 rounded-full transition text-sm">
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.bookings.index') }}" class="text-brand-dark hover:underline text-sm font-medium">Clear</a>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl">
                <div class="flex justify-between items-center px-6 py-5 border-b border-brand-light">
                    <h3 class="text-2xl font-title text-brand-dark">
                        Reservations ({{ $bookings->total() }})
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-brand-dark text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Resource</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Start</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">End</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($bookings as $booking)
                                <tr class="hover:bg-brand-light/40 transition">
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->id }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $booking->resource->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->start_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->end_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full
                                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $booking->status === 'pending'   ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                                        <a href="{{ route('bookings.show', $booking) }}" class="text-brand-primary hover:text-brand-dark font-bold mr-2">View</a>
                                        @if($booking->status === 'pending')
                                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Confirm</button>
                                            </form>
                                        @endif
                                        @if($booking->status !== 'cancelled')
                                            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold ml-2"
                                                    onclick="return confirm('Cancel this booking?')">Cancel</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400 italic">
                                        No bookings found with the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $bookings->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
