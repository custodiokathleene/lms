<?php

namespace App\Http\Controllers;

use App\Services\InventoryReportService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(protected InventoryReportService $service) {}

    public function index(Request $request)
    {
        $filter = $request->input('low_stock', 'all');

        if ($request->ajax() || $request->wantsJson()) {
            $items = $this->service->getItemsQuery($filter)->get([
                'id',
                'item_name',
                'quantity',
                'unit'
            ]);

            return response()->json([
                'items' => $items,
                'recentLogs' => $this->service->getRecentLogs(),
                'totalItems' => $this->service->getMetrics()['totalItems'],
                'lowStockItems' => $this->service->getMetrics()['lowStockItems'],
                'lowStockThreshold' => $this->service->getThreshold(),
                'lowStockFilter' => $filter,
            ]);
        }

        return view('owner.inventory-report');
    }
}
