@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Vehicles</h1>
        <a href="{{ route('vehicles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            Add New Vehicle
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if($vehicles->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">You haven't listed any vehicles yet.</p>
            <a href="{{ route('vehicles.create') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                List Your First Vehicle
            </a>
        </div>
    @else
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                @foreach($vehicles as $vehicle)
                    <li>
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    @if($vehicle->images->isNotEmpty())
                                        <img src="{{ Storage::url($vehicle->images->first()->image_path) }}" alt="{{ $vehicle->make }}" class="h-16 w-24 object-cover rounded">
                                    @else
                                        <div class="h-16 w-24 bg-gray-200 rounded flex items-center justify-center">
                                            <span class="text-gray-400 text-xs">No Image</span>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-indigo-600">
                                            {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}
                                        </h3>
                                        <p class="text-sm text-gray-500">${{ number_format($vehicle->price, 2) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $vehicle->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($vehicle->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2 sm:flex sm:justify-between">
                                <div class="sm:flex">
                                    <p class="flex items-center text-sm text-gray-500">
                                        {{ $vehicle->images->count() }} image(s)
                                    </p>
                                </div>
                                <div class="mt-2 flex items-center gap-2 sm:mt-0">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View</a>
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="text-gray-600 hover:text-gray-900 text-sm">Edit</a>
                                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
