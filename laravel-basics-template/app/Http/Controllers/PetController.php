<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    // show all
    public function index()
    {
        $pets = Pet::all();

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    // save pets
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|in:Dog,Cat,Bird,Other',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:50',
            'next_vaccination_date' => 'nullable|date',
        ]);

        Pet::create($validated);

        return redirect()->route('pets.index');
    }

    // form for editing
    public function edit(Pet $pet)
    {
        return view('pets.edit', compact('pet'));
    }

    // update
    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|in:Dog,Cat,Bird,Other',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:50',
            'next_vaccination_date' => 'nullable|date',
        ]);

        $pet->update($validated);

        return redirect()->route('pets.index');
    }

    // delete
    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('pets.index');
    }
}
