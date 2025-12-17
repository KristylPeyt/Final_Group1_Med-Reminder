<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use App\Models\User;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index()
    {
        $medications = Medication::with('user')->latest()->paginate(10);
        return view('admin.medications.index', compact('medications'));
    }

    public function create()
    {
        $users = User::all(); // to assign medication to a user
        return view('admin.medications.create', compact('users'));
    }

    public function store(Request $request)
    {
         $validated = $request->validate([
        'name'       => 'required|string|max:255',
        'dose'       => 'required|string|max:255',
        'frequency'  => 'required|string|max:255',
        'start_date' => 'required|date',
        'end_date'   => 'nullable|date|after_or_equal:start_date',
        'time'       => 'nullable',
        'schedule'   => 'nullable|string',
    ]);

        Medication::create([
        'user_id'    => auth()->id(),
        'name'       => $validated['name'],
        'dose'       => $validated['dose'],
        'frequency'  => $validated['frequency'],
        'start_date' => $validated['start_date'],
        'end_date'   => $validated['end_date'] ?? null,
        'time'       => $validated['time'] ?? null,
        'schedule'   => $validated['schedule'] ?? null,
    ]);

          return redirect()
        ->back()
        ->with('success', 'Medication added successfully.');

}

    public function show(Medication $medication)
    {
        return view('admin.medications.show', compact('medication'));
    }

    public function edit(Medication $medication)
    {
        $users = User::all();
        return view('admin.medications.edit', compact('medication', 'users'));
    }

    public function update(Request $request, Medication $medication)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'name'       => 'required|string|max:255',
            'dose'       => 'required|string|max:255',
            'frequency'  => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'time'       => 'nullable', // allow empty
        ]);

        $medication->update($request->all());
         // $medication->update($validated);

        $medication->taken = $request->has('taken') ? 1 : 0;
        $medication->save();

        return redirect()->route('admin.medications.index')->with('success', 'Medication updated successfully.');
    }


    public function destroy(Medication $medication)
    {
        $medication->delete();
        return redirect()->route('admin.medications.index')->with('success', 'Medication deleted successfully.');
    }
}
