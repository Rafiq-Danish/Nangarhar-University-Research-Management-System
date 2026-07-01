<?php

// app/Http/Controllers/FacultyController.php
namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    // Display a listing of the faculties
    public function index(Request $request)
    {

        // dd($request->all());
        $faculties = Faculty::when($request->filled('name'),
        function ($query) use ($request) {
            $query->where('name', 'like', "%{$request->name}%");
        })->paginate(15);

        $totalFaculties = $faculties->count();
        return view('faculty.index', compact('faculties', 'totalFaculties'));
    }

    // Show the form for creating a new faculty
    public function create()
    {
        return view('faculty.create');  // Return the create form view
    }

    // Store a newly created faculty in the database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Faculty::create([
            'name' => $request->name,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty created successfully');
    }

    // Show the form for editing the specified faculty
    public function edit($id)
    {
        $faculty = Faculty::findOrFail($id);  // Find faculty by ID
        return view('faculty.edit', compact('faculty'));  // Return the edit form view
    }

    // Update the specified faculty in the database
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $faculty = Faculty::findOrFail($id);
        $faculty->update([
            'name' => $request->name,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty updated successfully');
    }

    // Remove the specified faculty from the database
    public function destroy($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();

        return redirect()->route('faculties.index')->with('success', 'Faculty deleted successfully');
    }
}

