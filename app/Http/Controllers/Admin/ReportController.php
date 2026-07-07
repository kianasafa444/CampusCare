<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')->latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        return view('admin.reports.show', compact('report'));
    }

    public function update(UpdateReportStatusRequest $request, Report $report)
    {
        $report->update($request->validated());

        return redirect()->route('admin.reports.index')->with('success', 'Status laporan berhasil diperbarui.');
    }
}
