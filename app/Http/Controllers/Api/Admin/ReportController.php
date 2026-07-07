<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = Report::with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => ReportResource::collection($reports),
        ]);
    }

    public function show(Report $report): JsonResponse
    {
        $report->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => new ReportResource($report),
        ]);
    }

    public function update(UpdateReportStatusRequest $request, Report $report): JsonResponse
    {
        $report->update($request->validated());

        $report->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Report status updated successfully.',
            'data' => new ReportResource($report),
        ]);
    }
}
