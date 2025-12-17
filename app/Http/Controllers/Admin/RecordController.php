<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Record;

class RecordController extends Controller
{
    public function index()
    {
        $records = Record::with(['user', 'medication', 'medication.user'])
                     ->latest()
                     ->paginate(10);

    return view('admin.record.index', compact('records'));
    }

   public function create()
{
    // Get all medications to populate the dropdown
    $medications = \App\Models\Medication::all();
    return view('admin.record.create', compact('medications'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'details'       => 'required|string',
        'medication_id' => 'required|exists:medications,id', // ensure valid medication
    ]);

    Record::create($validated);

    return redirect()->route('admin.record.index')
                     ->with('success', 'Record created successfully.');
}

    public function show(Record $record)
    {
        return view('admin.records.show', compact('record'));
    }

    public function edit(Record $record)
    {
        return view('admin.record.edit', compact('record'));
    }

    public function update(Request $request, Medication $medication)
{
    // Validate input
    $request->validate([
        'user_id'   => 'required|exists:users,id',
        'name'      => 'required|string|max:255',
        'dose'      => 'required|string|max:255',
        'frequency' => 'required|string|max:255',
        'time'      => 'required|date',
        'start_date'=> 'required|date',
        'end_date'  => 'required|date|after_or_equal:start_date',
        'taken'     => 'nullable|boolean',
    ]);

    try {
        $medication->user_id   = $request->user_id;
        $medication->name      = $request->name;
        $medication->dose      = $request->dose;
        $medication->frequency = $request->frequency;
        $medication->time      = $request->time;
        $medication->start_date= $request->start_date;
        $medication->end_date  = $request->end_date;
        $medication->taken     = $request->has('taken') ? 1 : 0;

        $medication->save();

        return redirect()->route('admin.medications.index')
                         ->with('success', 'Medication updated successfully.');

    } catch (\Exception $e) {
        return redirect()->route('admin.medications.index')
                         ->with('error', 'Failed to update medication: ' . $e->getMessage());
    }
}

    public function destroy(Record $record)
    {
        $record->delete();

        return redirect()->route('admin.record.index')
            ->with('success', 'Record deleted successfully.');
    }

    // ✅ Pending records
       public function pending()
    {
        // Filter by status = 'pending'
        $records = Record::where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.record.pending', compact('records'));
    }

}
