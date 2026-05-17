<?php

namespace App\Http\Controllers;

use App\Services\SalesReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function __construct(protected SalesReportService $service) {}

    public function index(Request $request)
    {
        // Validate inputs
        $validated = $request->validate([
            'period' => 'nullable|in:daily,monthly,yearly,custom',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'limit' => 'nullable|integer|min:1',
            'page'  => 'nullable|integer|min:1',
            'search' => 'nullable|string|max:255',
            'sort'   => 'nullable|string',
            'order'  => 'nullable|in:asc,desc',
        ]);

        // Set defaults
        $period = $validated['period'] ?? 'monthly';
        $startDate = $validated['start_date'] ?? now()->format('Y-m-d');
        $endDate   = $validated['end_date'] ?? now()->format('Y-m-d');
        $limit = $validated['limit'] ?? 10;
        $page  = $validated['page'] ?? 1;

        // Get date range
        [$start, $end] = $this->service->getDateRange($period, $startDate, $endDate);

        // Metrics & charts (all time)
        $metrics = $this->service->getMetrics($start, $end);
        $statusDistribution = $this->service->getStatusDistribution($start, $end);
        $topServices = $this->service->getTopServices($start, $end);
        $revenueByMonth = $this->service->getRevenueByMonth();

        // Transactions query (paginated)
        $transactionsQuery = $this->service->getOrdersQuery($start, $end, $validated);

        $transactions = $transactionsQuery->paginate($limit, ['*'], 'page', $page);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'metrics' => $metrics,
                'statusDistribution' => $statusDistribution,
                'topServices' => $topServices,
                'revenueByMonth' => $revenueByMonth,
                'transactions' => [
                    'total' => $transactions->total(),
                    'rows' => $transactions->items(),
                ],
                'period' => $period,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]);
        }

        return view('owner.sales-report');
    }

    public function print(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:daily,monthly,yearly,custom',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $period = $validated['period'] ?? 'monthly';
        $startDate = $validated['start_date'] ?? now()->format('Y-m-d');
        $endDate   = $validated['end_date'] ?? now()->format('Y-m-d');

        [$start, $end] = $this->service->getDateRange($period, $startDate, $endDate);

        $metrics = $this->service->getMetrics($start, $end);
        $statusDistribution = $this->service->getStatusDistribution($start, $end);
        $topServices = $this->service->getTopServices($start, $end);
        $transactions = $this->service->getOrdersQuery($start, $end, [])
            ->with('customer')
            ->get();

        $pdf = Pdf::loadView('reports.sales-print', [
            'metrics' => $metrics,
            'statusDistribution' => $statusDistribution,
            'topServices' => $topServices,
            'transactions' => $transactions,
            'period' => ucfirst($period),
            'start' => $start,
            'end' => $end,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("Sales_Report_{$period}.pdf");
    }
}
