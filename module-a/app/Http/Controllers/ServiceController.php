<?php

namespace App\Http\Controllers;

use App\Models\Advert;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    
    private array $durations = ['vip' => 7, 'top' => 3];

    public function index(int $advertId) {
        
        return response()->json([
            Advert::findOrFail($advertId)->services()->orderBy('created_at', 'desc')->get()
        ]);

    }

    public function store(Request $request, int $advertId) {

        $advert = Advert::findOrFail($advertId);
        $user = Auth::user();

        if ($user->role !== 'moderator' && $advert->user_id !== $user->id) {

            return response()->json([
                'message' => 'Forbidden'
            ], 403);

        };

        ['type' => $type] = $request->validate(['type' => 'required|in:vip,top']);

        $existing = Service::where('advert_id', $advertId)
            ->where('type', $type)
            ->where('expires_at', '>', now())
            ->first();

        if ($existing) {
            $existing->update([
                'expires_at' => $existing->expires_at->addDays($this->durations[$type])
            ]);

            return response()->json(
                $existing->fresh()
            );
        };

        return response()->json(Service::create([
            'expires_at' => now()->addDays($this->durations[$type])
        ]), 201);

    }

}