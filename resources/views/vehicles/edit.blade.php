@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Vehicle</h1>

    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="make" :value="__('Make')" />
                <x-text-input id="make" class="block mt-1 w-full" type="text" name="make" :value="old('make', $vehicle->make)" required />
                <x-input-error :messages="$errors->get('make')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="model" :value="__('Model')" />
                <x-text-input id="model" class="block mt-1 w-full" type="text" name="model" :value="old('model', $vehicle->model)" required />
                <x-input-error :messages="$errors->get('model')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="year" :value="__('Year')" />
                <x-text-input id="year" class="block mt-1 w-full" type="number" name="year" :value="old('year', $vehicle->year)" min="1900" max="{{ date('Y') }}" required />
                <x-input-error :messages="$errors->get('year')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="price" :value="__('Price ($)')" />
                <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $vehicle->price)" min="0" step="0.01" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="mileage" :value="__('Mileage')" />
                <x-text-input id="mileage" class="block mt-1 w-full" type="number" name="mileage" :value="old('mileage', $vehicle->mileage)" min="0" />
                <x-input-error :messages="$errors->get('mileage')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="fuel_type" :value="__('Fuel Type')" />
                <select id="fuel_type" name="fuel_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Select</option>
                    <option value="Gasoline" {{ old('fuel_type', $vehicle->fuel_type) == 'Gasoline' ? 'selected' : '' }}>Gasoline</option>
                    <option value="Diesel" {{ old('fuel_type', $vehicle->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="Electric" {{ old('fuel_type', $vehicle->fuel_type) == 'Electric' ? 'selected' : '' }}>Electric</option>
                    <option value="Hybrid" {{ old('fuel_type', $vehicle->fuel_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    <option value="Other" {{ old('fuel_type', $vehicle->fuel_type) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                <x-input-error :messages="$errors->get('fuel_type')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="transmission" :value="__('Transmission')" />
                <select id="transmission" name="transmission" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Select</option>
                    <option value="Automatic" {{ old('transmission', $vehicle->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                    <option value="Manual" {{ old('transmission', $vehicle->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Semi-Auto" {{ old('transmission', $vehicle->transmission) == 'Semi-Auto' ? 'selected' : '' }}>Semi-Auto</option>
                </select>
                <x-input-error :messages="$errors->get('transmission')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="color" :value="__('Color')" />
                <x-text-input id="color" class="block mt-1 w-full" type="text" name="color" :value="old('color', $vehicle->color)" />
                <x-input-error :messages="$errors->get('color')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status" :value="__('Status')" />
                <select id="status" name="status" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="active" {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $vehicle->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="description" :value="__('Description')" />
            <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $vehicle->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        @if($vehicle->images->isNotEmpty())
        <div class="mt-4">
            <x-input-label :value="__('Current Images')" />
            <div class="grid grid-cols-3 gap-2 mt-2">
                @foreach($vehicle->images as $image)
                    <div class="relative">
                        <img src="{{ Storage::url($image->image_path) }}" class="h-24 w-full object-cover rounded">
                        @can('delete', $vehicle)
                        <form action="{{ route('vehicles.deleteImage', $image) }}" method="POST" class="absolute top-0 right-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">×</button>
                        </form>
                        @endcan
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-4">
            <x-input-label for="images" :value="__('Add More Images')" />
            <input type="file" name="images[]" id="images" multiple accept="image/*" class="block mt-1 w-full">
            <x-input-error :messages="$errors->get('images')" class="mt-2" />
            <x-input-error :messages="$errors->get('images.*')" class="mt-2" />
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('vehicles.my') }}" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 mr-2">
                Cancel
            </a>
            <x-primary-button>
                {{ __('Update Vehicle') }}
            </x-primary-button>
        </div>
    </form>
</div>
@endsection
