<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Item */
class ItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $id = $this->id;

        return [
            'id' => $id,
            'name' => $this->name,
            '_links' => [
                'self' => ['href' => url("/api/items/{$id}"), 'method' => 'GET'],
                'update' => ['href' => url("/api/items/{$id}"), 'method' => 'PUT'],
                'delete' => ['href' => url("/api/items/{$id}"), 'method' => 'DELETE'],
                'list' => ['href' => url('/api/list'), 'method' => 'GET'],
            ],
        ];
    }
}
