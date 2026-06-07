<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lieu;
use Illuminate\Http\Request;

class LieuController extends Controller
{
        public function index()
    {
        return auth()->user()
            ->lieux()
            ->latest()
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        return Lieu::create([
            'user_id' => auth()->id(),
            'nom' => $request->nom,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'adresse' => $request->adresse,
        ]);
    }
    public function test()
    {
        return 'bienvenue';
    }
}
