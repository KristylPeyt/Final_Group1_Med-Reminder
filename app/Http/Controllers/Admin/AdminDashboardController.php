<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Medication;
use App\Models\Record;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $totalUsers = User::count();
        $totalMedications = Medication::count();
        $totalRecords = Record::count();
        $pendingMedications = Medication::where('taken', false)->count();

        $medications = Medication::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalMedications', 'totalRecords', 'pendingMedications', 'medications'
        ));
    }
}
