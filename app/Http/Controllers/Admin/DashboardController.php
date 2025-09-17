<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Employee;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'total_services' => Service::count(),
            'total_employees' => Employee::count(),
            'total_clients' => User::where('is_admin', false)->count(),
        ];

        $recent_appointments = Appointment::with(['user', 'service', 'employee'])
                                         ->orderBy('created_at', 'desc')
                                         ->take(5)
                                         ->get();

        return view('admin.dashboard', compact('stats', 'recent_appointments'));
    }
}