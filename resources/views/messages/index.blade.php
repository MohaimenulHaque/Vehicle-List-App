@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Messages</h1>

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
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Received Messages</h2>
            @if($receivedMessages->isEmpty())
                <p class="text-gray-500">No received messages.</p>
            @else
                <div class="space-y-4">
                    @foreach($receivedMessages as $message)
                        <div class="bg-white rounded-lg shadow p-4 {{ !$message->read_at ? 'border-l-4 border-indigo-500' : '' }}">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium">{{ $message->sender->name }}</p>
                                    <p class="text-sm text-gray-500">About: {{ $message->vehicle->year }} {{ $message->vehicle->make }} {{ $message->vehicle->model }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 text-gray-700">{{ Str::limit($message->message, 100) }}</p>
                            <div class="mt-3 flex gap-2">
                                @if(!$message->read_at)
                                    <form action="{{ route('messages.markAsRead', $message) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-900">Mark as read</button>
                                    </form>
                                @endif
                                <a href="{{ route('vehicles.show', $message->vehicle) }}" class="text-sm text-gray-600 hover:text-gray-900">View Vehicle</a>
                                <form action="{{ route('messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Sent Messages</h2>
            @if($sentMessages->isEmpty())
                <p class="text-gray-500">No sent messages.</p>
            @else
                <div class="space-y-4">
                    @foreach($sentMessages as $message)
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium">To: {{ $message->receiver->name }}</p>
                                    <p class="text-sm text-gray-500">About: {{ $message->vehicle->year }} {{ $message->vehicle->make }} {{ $message->vehicle->model }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 text-gray-700">{{ Str::limit($message->message, 100) }}</p>
                            <div class="mt-3 flex gap-2">
                                <a href="{{ route('vehicles.show', $message->vehicle) }}" class="text-sm text-gray-600 hover:text-gray-900">View Vehicle</a>
                                <form action="{{ route('messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
