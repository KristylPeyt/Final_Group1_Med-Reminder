<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medication;
use App\Models\User;

class AdminMedicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin'); // adjust if using a different guard
    }

    /* =========================
       SHOW PAGINATED MEDICATIONS
    ========================== */
    public function index()
    {
         $medications = Medication::with('user')->latest()->paginate(20);
         return view('admin.medications.index', compact('medications'));
    }

    /* =========================
       DELETE MEDICATION
    ========================== */
    public function destroy($id)
    {
         $med = Medication::findOrFail($id);
        $med->delete();

        return redirect()->back()->with('success', 'Medication deleted successfully.');
    }

    /* =========================
       OPTIONAL: AJAX LIST FOR LIVE UPDATES
    ========================== */
    public function list()
    {
        $medications = Medication::with('user')
            ->latest()
            ->get([
                'id', 'user_id', 'name', 'dose', 'frequency',
                'start_date', 'end_date', 'time', 'schedule', 'taken'
            ]);

        return response()->json($medications);
    }
 
    // Edit
    public function edit($id)
{
    // Find the medication or fail
    $medication = Medication::findOrFail($id);

    // Optional: if you want to allow changing the user
    $users = User::all();

    return view('admin.medications.edit', compact('medication', 'users'));
}

public function update(Request $request, $id)
{
    $medication = Medication::findOrFail($id);

    // Validate input
    $validated = $request->validate([
        'user_id'   => 'required|exists:users,id',
        'name'      => 'required|string|max:255',
        'dose'      => 'nullable|string|max:255',
        'frequency' => 'nullable|string|max:255',
        'time'      => 'nullable',
        'start_date'=> 'required|date',
        'end_date'  => 'required|date|after_or_equal:start_date',
        'taken'     => 'nullable|boolean',
    ]);

    // Update medication
    $medication->update([
        'user_id'   => $validated['user_id'],
        'name'      => $validated['name'],
        'dose'      => $validated['dose'],
        'frequency' => $validated['frequency'],
        'time'      => $validated['time'],
        'start_date'=> $validated['start_date'],
        'end_date'  => $validated['end_date'],
        'taken'     => $request->has('taken') ? 1 : 0, // checkbox handling
    ]);

    return redirect()->route('admin.medications.index')->with('success', 'Medication updated successfully.');
}
}
