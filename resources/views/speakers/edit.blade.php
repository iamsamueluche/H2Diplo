<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Speaker') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <!-- Optionally display validation errors or status messages -->
                <form action="{{ route('speakers.update', $speaker->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-4">
                        <label for="name" class="block font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $speaker->name) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="title" class="block font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $speaker->title) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="description" class="block font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md" required>{{ old('description', $speaker->description) }}</textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="image" class="block font-medium text-gray-700">Image</label>
                        <input type="file" name="image" id="image" class="mt-1 block w-full border-gray-300 rounded-md">
                        @if ($speaker->image)
                            <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}" class="mt-2 h-20">
                        @endif
                    </div>
                    
                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
                            Update Speaker
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
