<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()
            ->with(['user', 'images'])
            ->where('status', 'active')
            ->latest()
            ->get();
        
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $user = auth()->user();

        $existingFavorite = $user->favorites()->where('vehicle_id', $vehicle->id)->first();

        if ($existingFavorite) {
            $existingFavorite->delete();
            $status = 'removed';
        } else {
            $user->favorites()->attach($vehicle->id);
            $status = 'added';
        }

        return back()->with('status', $status);
    }
}
