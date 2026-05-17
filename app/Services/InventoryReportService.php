<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemLog;
use Illuminate\Support\Facades\DB;

class InventoryReportService
{
    protected const LOW_STOCK_THRESHOLD = 10;

    public function getThreshold(): int
    {
        return self::LOW_STOCK_THRESHOLD;
    }

    public function getItemsQuery(?string $filter = 'all')
    {
        return Item::query()
            ->when($filter === 'low', fn($q) => $q->where('quantity', '<=', self::LOW_STOCK_THRESHOLD))
            ->orderBy('item_name');
    }

    public function getMetrics(): array
    {
        $threshold = self::LOW_STOCK_THRESHOLD;

        return [
            'totalItems' => Item::count(),
            'lowStockItems' => Item::where('quantity', '<=', $threshold)->count(),
            'lowStockThreshold' => $threshold,
        ];
    }

    public function getRecentLogs(int $limit = 10): \Illuminate\Support\Collection
    {
        return ItemLog::with(['item', 'staff'])
            ->orderByDesc('log_date')
            ->limit($limit)
            ->get()
            ->map(fn($log) => [
                'id' => $log->id,
                'item_name' => $log->item?->item_name ?? 'Deleted Item',
                'change_type' => $log->change_type,
                'quantity' => $log->quantity,
                'description' => $log->description ?? '—',
                'staff_name' => $log->staff
                    ? trim("{$log->staff->first_name} "
                        . ($log->staff->middle_name ? $log->staff->middle_name . ' ' : '')
                        . $log->staff->last_name
                        . ($log->staff->extension ? " {$log->staff->extension}" : ''))
                    : 'System',
                'log_date' => $log->log_date->format('M d, Y h:i A'),
            ]);
    }
}
