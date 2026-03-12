@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Vehicles for Sale</h1>
        @auth
            <a href="{{ route('vehicles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                List Your Vehicle
            </a>
        @endauth
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($vehicles->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">No vehicles listed yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($vehicles as $vehicle)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @if($vehicle->images->isNotEmpty())
                        <img src="{{ Storage::url($vehicle->images->first()->image_path) }}" alt="{{ $vehicle->make }} {{ $vehicle->model }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No Image</span>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h2>
                                <p class="text-xl font-bold text-indigo-600">${{ number_format($vehicle->price, 2) }}</p>
                            </div>
                            @auth
                                <form action="{{ route('favorites.toggle') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                                    <button type="submit" class="text-2xl {{ $vehicle->isFavoritedBy(auth()->user()) ? 'text-red-500' : 'text-gray-300' }}">
                                        ♥
                                    </button>
                                </form>
                            @endauth
                        </div>
                        
                        <div class="mt-2 flex gap-2 text-sm text-gray-500">
                            @if($vehicle->mileage)
                                <span>{{ number_format($vehicle->mileage) }} mi</span>
                            @endif
                            @if($vehicle->fuel_type)
                                <span>• {{ $vehicle->fuel_type }}</span>
                            @endif
                            @if($vehicle->transmission)
                                <span>• {{ $vehicle->transmission }}</span>
                            @endif
                        </div>
                        
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="mt-4 block w-full text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $vehicles->links() }}
        </div>
    @endif
</div>
@endsection
