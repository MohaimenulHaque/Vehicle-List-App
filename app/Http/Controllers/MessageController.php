<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $receivedMessages = auth()->user()->receivedMessages()
            ->with(['sender', 'vehicle'])
            ->latest()
            ->get();

        $sentMessages = auth()->user()->sentMessages()
            ->with(['receiver', 'vehicle'])
            ->latest()
            ->get();

        return view('messages.index', compact('receivedMessages', 'sentMessages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        if ($vehicle->user_id === auth()->id()) {
            return back()->with('error', 'You cannot message your own vehicle!');
        }

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $vehicle->user_id,
            'vehicle_id' => $vehicle->id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

    public function markAsRead(Message $message)
    {
        if ($message->receiver_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized');
        }

        $message->update(['read_at' => now()]);

        return back();
    }

    public function destroy(Message $message)
    {
        if ($message->sender_id !== auth()->id() && $message->receiver_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized');
        }

        $message->delete();

        return back()->with('success', 'Message deleted successfully!');
    }
}
