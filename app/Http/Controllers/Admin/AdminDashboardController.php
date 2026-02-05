<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminDashboardFilterRequest;
use App\Services\Admin\AdminDashboardService;
use App\Services\Admin\AdminReportExportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminDashboardService $dashboardService,
        private readonly AdminReportExportService $reportExportService
    ) {
    }

    public function index(AdminDashboardFilterRequest $request): View
    {
        return view('admin.authors.index', $this->dashboardService->buildIndexData($request));
    }

    public function exportCsv(AdminDashboardFilterRequest $request): StreamedResponse
    {
        $data = $this->dashboardService->buildExportData($request);

        return $this->reportExportService->streamCsv($data);
    }

    public function trendData(AdminDashboardFilterRequest $request): JsonResponse
    {
        return response()->json($this->dashboardService->buildTrendData($request));
    }
}

