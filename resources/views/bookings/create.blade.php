<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Resource Selection -->
                    <div class="mb-6">
                        <label for="resource_id" class="block text-sm font-medium text-brand-dark mb-2 font-bold uppercase tracking-wide text-xs">Select Pitch or Court</label>
                        <select name="resource_id" id="resource_id" class="w-full border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-md shadow-sm" required>
                            <option value="">-- Choose an installation --</option>
                            @foreach($resources as $resource)
                                <option value="{{ $resource->id }}" {{ (isset($selectedResource) && $selectedResource->id == $resource->id) ? 'selected' : '' }}>
                                    {{ $resource->name }} ({{ $resource->location }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Start Date -->
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-brand-dark mb-2 font-bold uppercase tracking-wide text-xs">Start Time</label>
                            <input type="datetime-local" name="start_date" id="start_date" class="w-full border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-md shadow-sm" required value="{{ old('start_date') }}">
                        </div>

                        <!-- End Date -->
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-brand-dark mb-2 font-bold uppercase tracking-wide text-xs">End Time</label>
                            <input type="datetime-local" name="end_date" id="end_date" class="w-full border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-md shadow-sm" required value="{{ old('end_date') }}">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-8">
                        <label for="notes" class="block text-sm font-medium text-brand-dark mb-2 font-bold uppercase tracking-wide text-xs">Notes / Observations</label>
                        <textarea name="notes" id="notes" rows="3" class="w-full border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-md shadow-sm" placeholder="Any special requests?">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('bookings.index') }}" class="text-gray-600 hover:text-brand-dark font-medium transition">Cancel</a>
                        <button type="submit" class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-8 rounded-full shadow-lg transition transform hover:scale-105">
                            Confirm Booking
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
