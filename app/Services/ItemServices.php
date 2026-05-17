<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;

class ItemServices
{
    public function getAllItems(array $validated): Builder
    {
        return Item::query()
            ->when($validated['search'] ?? null, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('item_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                !empty($validated['sort']),
                fn($q) => $q->orderBy(
                    $validated['sort'],
                    $validated['order'] ?? 'asc'
                )
            );
    }

    public function create(array $data): Item
    {
        return Item::create($data);
    }

    public function update(int $id, array $data): Item
    {
        $item = Item::findOrFail($id);
        $item->update($data);
        return $item;
    }
}
