<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;

class ServiceServices
{
    public function getAllServices(array $validated): Builder
    {
        return Service::query()
            ->when($validated['search'] ?? null, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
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

    public function create(array $data): Service
    {
        return Service::create($data);
    }

    public function update(int $id, array $data): Service
    {
        $service = Service::findOrFail($id);
        $service->update($data);
        return $service;
    }
}
