<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg mb-4">Welcome, {{ auth()->user()->name }}!</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <a href="{{ route('vehicles.create') }}" class="block p-4 bg-indigo-100 rounded-lg hover:bg-indigo-200">
                            <h3 class="font-semibold text-indigo-700">List a Vehicle</h3>
                            <p class="text-sm text-indigo-600">Post your vehicle for sale</p>
                        </a>
                        
                        <a href="{{ route('vehicles.my') }}" class="block p-4 bg-green-100 rounded-lg hover:bg-green-200">
                            <h3 class="font-semibold text-green-700">My Vehicles</h3>
                            <p class="text-sm text-green-600">Manage your listings</p>
                        </a>
                        
                        <a href="{{ route('favorites.index') }}" class="block p-4 bg-red-100 rounded-lg hover:bg-red-200">
                            <h3 class="font-semibold text-red-700">Favorites</h3>
                            <p class="text-sm text-red-600">View your saved vehicles</p>
                        </a>
                        
                        <a href="{{ route('messages.index') }}" class="block p-4 bg-blue-100 rounded-lg hover:bg-blue-200">
                            <h3 class="font-semibold text-blue-700">Messages</h3>
                            <p class="text-sm text-blue-600">Check your messages</p>
                        </a>
                        
                        <a href="{{ route('home') }}" class="block p-4 bg-gray-100 rounded-lg hover:bg-gray-200">
                            <h3 class="font-semibold text-gray-700">Browse Vehicles</h3>
                            <p class="text-sm text-gray-600">View all vehicles for sale</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
