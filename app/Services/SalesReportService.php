<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesReportService
{
    public function getDateRange(string $period, string $startDate, ?string $endDate = null): array
    {
        $start = Carbon::parse($startDate);
        $end = $endDate ? Carbon::parse($endDate) : $start;

        return match ($period) {
            'daily'   => [$start->copy()->startOfDay(), $start->copy()->endOfDay()],
            'monthly' => [$start->copy()->startOfMonth(), $start->copy()->endOfMonth()],
            'yearly'  => [$start->copy()->startOfYear(), $start->copy()->endOfYear()],
            default   => [$start->copy()->startOfDay(), $end->copy()->endOfDay()],
        };
    }

    public function getMetrics(Carbon $start, Carbon $end): array
    {
        $paidOrders = Order::where('payment_status', 'Paid');

        return [
            'totalRevenue' => $paidOrders->clone()
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('total_amount'),

            'dailyIncome' => $paidOrders->clone()
                ->whereDate('transaction_date', today())
                ->sum('total_amount'),

            'monthlyIncome' => $paidOrders->clone()
                ->whereBetween('transaction_date', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_amount'),

            'yearlyIncome' => $paidOrders->clone()
                ->whereBetween('transaction_date', [now()->startOfYear(), now()->endOfYear()])
                ->sum('total_amount'),

            'transactionCount' => Order::whereBetween('transaction_date', [$start, $end])->count(),
        ];
    }

    public function getStatusDistribution(Carbon $start, Carbon $end): array
    {
        return Order::whereBetween('transaction_date', [$start, $end])
            ->groupBy('transaction_status')
            ->selectRaw('transaction_status, COUNT(*) as count')
            ->pluck('count', 'transaction_status')
            ->toArray();
    }

    public function getTopServices(Carbon $start, Carbon $end, int $limit = 5): \Illuminate\Support\Collection
    {
        return OrderItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('services', 'transaction_items.service_id', '=', 'services.id')
            ->whereBetween('transactions.transaction_date', [$start, $end])
            ->where('transactions.payment_status', 'Paid')
            ->groupBy('services.id', 'services.name')
            ->selectRaw('
                services.name,
                SUM(transaction_items.subtotal) as total_revenue,
                SUM(transaction_items.quantity) as total_quantity
            ')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();
    }

    public function getRevenueByMonth(int $months = 6): \Illuminate\Support\Collection
    {
        return Order::where('payment_status', 'Paid')
            ->where('transaction_date', '>=', now()->subMonths($months))
            ->groupBy(DB::raw('DATE_FORMAT(transaction_date, "%Y-%m")'))
            ->selectRaw('
                DATE_FORMAT(transaction_date, "%Y-%m") as month,
                SUM(total_amount) as total
            ')
            ->orderBy('month')
            ->get()
            ->map(fn($item) => [
                'month' => Carbon::createFromFormat('Y-m', $item->month)->format('M Y'),
                'total' => (float) $item->total
            ]);
    }

    public function getOrders(Carbon $start, Carbon $end): \Illuminate\Support\Collection
    {
        return Order::with(['customer', 'transactionItems.service'])
            ->whereBetween('transaction_date', [$start, $end])
            ->orderByDesc('transaction_date')
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'transaction_number' => $t->transaction_number,
                'customer_name' => trim("{$t->customer->first_name} "
                    . ($t->customer->middle_name ? "{$t->customer->middle_name} " : '')
                    . $t->customer->last_name
                    . ($t->customer->extension ? " {$t->customer->extension}" : '')),
                'transaction_date' => $t->transaction_date,
                'total_amount' => (float) $t->total_amount,
                'transaction_status' => $t->transaction_status,
                'payment_status' => $t->payment_status,
                'services' => $t->transactionItems->map(fn($ti) => [
                    'name' => $ti->service->name,
                    'quantity' => $ti->quantity,
                    'subtotal' => (float) $ti->subtotal,
                ])->toArray(),
            ]);
    }

    // Returns a query builder for transactions (supports search & sort)
    public function getOrdersQuery($start, $end, array $filters)
    {
        return Order::with(['customer', 'staff', 'transactionItems.service'])
            ->whereBetween('transaction_date', [$start, $end])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('transaction_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($c) use ($search) {
                            $c->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filters['sort']), function ($q) use ($filters) {
                $q->orderBy($filters['sort'], $filters['order'] ?? 'asc');
            })
            ->orderBy('transaction_date', 'desc'); // default order
    }
}
