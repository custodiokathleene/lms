<?php

namespace App\Http\Resources\Inventory;

use Illuminate\Http\Resources\Json\JsonResource;

class RecentLogCollection extends JsonResource
{
    public function toArray($request)
    {
        return $this->resource; // Already formatted in service
    }
}
