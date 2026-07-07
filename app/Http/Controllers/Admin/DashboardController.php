<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReports = Report::count();
        $pending = Report::where('status', 'Pending')->count();
        $onProgress = Report::where('status', 'On Progress')->count();
        $completed = Report::where('status', 'Completed')->count();
        $rejected = Report::where('status', 'Rejected')->count();

        $recentReports = Report::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalReports', 'pending', 'onProgress', 'completed', 'rejected', 'recentReports'));
    }
}
