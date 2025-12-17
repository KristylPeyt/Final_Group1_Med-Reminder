<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medication;
use App\Models\Record;
use App\Events\MedicationCreated;

class UserMedicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // PAGE
    public function index()
    {
        return view('layouts.medications');
    }

    // LIST user medications
    public function list()
    {
        $medications = Medication::where('user_id', auth()->id())
            ->orderBy('schedule', 'asc')
            ->get(['id', 'name', 'dosage', 'frequency', 'time', 'notes', 'taken', 'schedule', 'start_date', 'end_date']);

        return response()->json($medications);
    }

    // Save
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'dose' => 'required|string',
        'frequency' => 'required|string',
        'time' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date',
    ]);

    $med = Medication::create([
        'name' => $validated['name'],
        'dose' => $validated['dose'],
        'frequency' => $validated['frequency'],
        'time' => $validated['time'],
        'start_date' => $validated['start_date'],
        'end_date' => $validated['end_date'],
        'user_id' => auth()->id(),
    ]);

    return response()->json(['success' => true, 'medication' => $med]);
}

    // SHOW (for editing)
    public function show($id)
    {
        $medication = Medication::where('user_id', auth()->id())
            ->findOrFail($id);

        return response()->json($medication);
    }

    // UPDATE user medication
    public function update(Request $request, $id)
    {
        $medication = Medication::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'time' => 'required',
            'schedule' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
            'taken' => 'nullable|boolean',
        ]);

        $medication->update($validated);

        // Optional: update the related record if needed
        $record = Record::where('medication_id', $medication->id)->first();
        if ($record) {
            $record->update([
                'name' => $medication->name,
                'details' => $medication->notes ?? '',
                'taken' => $medication->taken,
            ]);
        }

        return response()->json([
            'success' => true,
            'medication' => $medication
        ]);
    }

    // DELETE user medication
    public function destroy($id)
    {
        $medication = Medication::where('user_id', auth()->id())->findOrFail($id);

        // Delete the related record first
        Record::where('medication_id', $medication->id)->delete();

        // Delete the medication
        $medication->delete();

        return response()->json([
            'success' => true,
            'message' => 'Medication deleted successfully'
        ]);
    }
}
