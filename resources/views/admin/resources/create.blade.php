<x-app-layout>
    <x-slot name="header">
        <h2 class="font-title text-3xl text-brand-dark leading-tight">
            {{ __('Create New Resource') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('admin.resources.store') }}" method="POST">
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

                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-brand-dark mb-2 font-bold uppercase tracking-wide text-xs">Resource Name</label>
                        <input type="text" name="name" id="name" class="w-full border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-md shadow-sm placeholder-gray-300" placeholder="e.g. Center Padel Court" required value="{{ old('name') }}">
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="3" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" placeholder="Describe the installation...">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                            <input type="text" name="location" id="location" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" placeholder="e.g. North Zone" required value="{{ old('location') }}">
                        </div>

                        <div>
                            <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">Capacity (people)</label>
                            <input type="number" name="capacity" id="capacity" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" required min="1" value="{{ old('capacity', 1) }}">
                        </div>
                    </div>

                    <div class="mb-8">
                        <label for="image_path" class="block text-sm font-medium text-gray-700 mb-2">Image Filename (existing in imagenes/ folder)</label>
                        <input type="text" name="image_path" id="image_path" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm" placeholder="e.g. tenis.png" value="{{ old('image_path') }}">
                        <p class="text-xs text-gray-500 mt-1">Hint: Use 'futbol.png', 'tenis.png', 'baloncesto.png' or 'rugby.png'.</p>
                    </div>

                    <div class="flex items-center justify-end space-x-4 border-t border-brand-light pt-6">
                        <a href="{{ route('admin.resources.index') }}" class="text-gray-600 hover:text-brand-dark font-medium transition">Back to list</a>
                        <button type="submit" class="bg-brand-primary hover:bg-brand-dark text-white font-bold py-2 px-10 rounded-full shadow-lg transition transform hover:scale-105">
                            Save Resource
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
