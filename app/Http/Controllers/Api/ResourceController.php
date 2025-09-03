<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Person;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          return response()->json(Person::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string',
            'age'    => 'required|integer',
            'gender' => 'required|in:male,female,other', // dropdown
            'hobbies'=> 'nullable|array', // checkbox (array of values)
        ]);

        $profile = Person::create($validated);

        return response()->json([
            'message' => 'Profile created successfully',
            'data' => $profile
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $profile = Person::findOrFail($id);
        return response()->json($profile);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $profile = Person::findOrFail($id);

        $validated = $request->validate([
            'name'   => 'sometimes|string',
            'age'    => 'sometimes|integer',
            'gender' => 'sometimes|in:male,female,other',
            'hobbies'=> 'nullable|array',
        ]);

        $profile->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => $profile
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $profile = Person::findOrFail($id);
        $profile->delete();

        return response()->json([
            'message' => 'Profile deleted successfully'
        ]);
    }
}

   

    

    



    