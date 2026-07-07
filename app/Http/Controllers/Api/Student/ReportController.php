<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = Report::where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => ReportResource::collection($reports),
        ]);
    }

    public function store(StoreReportRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('reports', 'public');
        }

        $report = Report::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Report created successfully.',
            'data' => new ReportResource($report),
        ], 201);
    }

    public function show(Report $report): JsonResponse
    {
        if ($report->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You do not own this report.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => new ReportResource($report),
        ]);
    }
}
