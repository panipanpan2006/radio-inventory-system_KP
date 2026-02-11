<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller{
    protected $dashboardService;
    public function __construct(DashboardService $dashboardService){
        $this->dashboardService = $dashboardService;
    }

    public function index(): JsonResponse{
        $data = $this->dashboardService->getDashboardData();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function statistics(): JsonResponse{
        $stats = $this->dashboardService->getStatistics();
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function showIndex()
    {
        $data = $this->dashboardService->getDashboardData();
        return view('dashboard.index', ['dashboardData' => $data]);
    }
}
