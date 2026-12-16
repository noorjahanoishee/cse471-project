<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analyticsService) {}

    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $area = $request->input('area');

        $data = $this->analyticsService->getDashboardData($startDate, $endDate, $area);

        return view('analytics.index', array_merge($data, compact('startDate', 'endDate', 'area')));
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'rides_per_area');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $area = $request->input('area');

        $report = $this->analyticsService->getExportRows($type, $startDate, $endDate, $area);
        $filename = "{$type}_" . now()->format('Y-m-d') . ".csv";

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $report['headers']);
            foreach ($report['rows'] as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
