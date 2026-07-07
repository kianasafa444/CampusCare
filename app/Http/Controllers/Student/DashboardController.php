<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalReports = Report::where('user_id', $user->id)->count();
        $pending = Report::where('user_id', $user->id)->where('status', 'Pending')->count();
        $onProgress = Report::where('user_id', $user->id)->where('status', 'On Progress')->count();
        $completed = Report::where('user_id', $user->id)->where('status', 'Completed')->count();

        return view('student.dashboard', compact('totalReports', 'pending', 'onProgress', 'completed'));
    }
}
