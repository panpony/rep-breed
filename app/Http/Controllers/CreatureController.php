<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCreatureRequest;
use App\Models\Creature;


class CreatureController extends Controller
{
    public function index()
    {
        return view('creatures.index', [
            'creatures' => Creature::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('creatures.create');
    }

    public function store(StoreCreatureRequest $request)
    {
        $creature = Creature::create($request->validated());
        return redirect()->route('creatures.show', $creature);
    }

    public function show(Creature $creature)
    {
        return view('creatures.show', compact('creature'));
    }
}
