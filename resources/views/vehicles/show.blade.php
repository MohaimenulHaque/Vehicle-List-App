@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            @if($vehicle->images->isNotEmpty())
                <div class="mb-4">
                    <img src="{{ Storage::url($vehicle->images->first()->image_path) }}" alt="{{ $vehicle->make }}" class="w-full h-96 object-cover rounded-lg">
                </div>
                @if($vehicle->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($vehicle->images as $image)
                            <img src="{{ Storage::url($image->image_path) }}" class="h-20 w-full object-cover rounded cursor-pointer">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-400">No Image Available</span>
                </div>
            @endif
        </div>

        <div>
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h1>
                    <p class="text-2xl font-bold text-indigo-600 mt-2">${{ number_format($vehicle->price, 2) }}</p>
                </div>
                @auth
                    <form action="{{ route('favorites.toggle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <button type="submit" class="text-4xl {{ $vehicle->isFavoritedBy(auth()->user()) ? 'text-red-500' : 'text-gray-300' }}">
                            ♥
                        </button>
                    </form>
                @endauth
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4">
                @if($vehicle->mileage)
                    <div>
                        <p class="text-sm text-gray-500">Mileage</p>
                        <p class="font-medium">{{ number_format($vehicle->mileage) }} miles</p>
                    </div>
                @endif
                @if($vehicle->fuel_type)
                    <div>
                        <p class="text-sm text-gray-500">Fuel Type</p>
                        <p class="font-medium">{{ $vehicle->fuel_type }}</p>
                    </div>
                @endif
                @if($vehicle->transmission)
                    <div>
                        <p class="text-sm text-gray-500">Transmission</p>
                        <p class="font-medium">{{ $vehicle->transmission }}</p>
                    </div>
                @endif
                @if($vehicle->color)
                    <div>
                        <p class="text-sm text-gray-500">Color</p>
                        <p class="font-medium">{{ $vehicle->color }}</p>
                    </div>
                @endif
            </div>

            @if($vehicle->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Description</h3>
                    <p class="mt-2 text-gray-600">{{ $vehicle->description }}</p>
                </div>
            @endif

            <div class="mt-6 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900">Seller Information</h3>
                <div class="mt-2">
                    <p class="font-medium">{{ $vehicle->user->name }}</p>
                    @if($vehicle->user->phone)
                        <p class="text-gray-600">Phone: {{ $vehicle->user->phone }}</p>
                    @endif
                    @if($vehicle->user->address)
                        <p class="text-gray-600">Address: {{ $vehicle->user->address }}</p>
                    @endif
                </div>
            </div>

            @auth
                @if(auth()->id() !== $vehicle->user_id && $vehicle->status === 'active')
                    <div class="mt-6 border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900">Contact Seller</h3>
                        <form action="{{ route('messages.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                            <div>
                                <textarea name="message" rows="3" placeholder="Your message..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                <x-input-error :messages="$errors->get('message')" class="mt-2" />
                            </div>
                            <x-primary-button class="mt-2">
                                Send Message
                            </x-primary-button>
                        </form>
                    </div>
                @endif
            @else
                <div class="mt-6 border-t pt-6">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-900">Login to contact seller</a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
