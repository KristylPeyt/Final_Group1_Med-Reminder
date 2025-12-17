<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Medication;
use App\Models\Reminder;
use App\Models\Record;
use Illuminate\Support\Facades\Auth;



class DashboardController extends Controller
{
    /**
     * Show the dashboard with stats, reminders, and medications.
     */
    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();

        // Today's medications (scheduled for today)
        $todaysMedications = Medication::where('user_id', $userId)
            ->whereDate('schedule', $today)
            ->count();

        // Missed medications (not taken and schedule in the past)
        $missedMedications = Medication::where('user_id', $userId)
            ->where('taken', 0)
            ->whereDate('schedule', '<', $today)
            ->count();

        // Completed medications (taken)
        $completedMedications = Medication::where('user_id', $userId)
            ->where('taken', 1)
            ->count();

        return view('dashboard', compact(
            'todaysMedications',
            'missedMedications',
            'completedMedications'
        ));
    }


     // Fetch today's medications
      public function todayMedications()
    {
        $today = Carbon::today()->toDateString();

        $medications = Medication::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get();

        return response()->json($medications);
    }

    /**
     * Fetch medications dynamically for JS (calendar + sidebar).
     */
    public function fetchMedications()
    {
        $medications = Medication::where('user_id', Auth::id())
                                 ->whereNotNull('schedule')
                                 ->orderBy('schedule', 'asc')
                                 ->get(['name', 'schedule']);

        return response()->json($medications);
    }
}