<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\ShoppingList */
class ShoppingListResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at?->clone()->utc()->format('Y-m-d\TH:i:s\Z'),
            'updated_at' => $this->updated_at?->clone()->utc()->format('Y-m-d\TH:i:s\Z'),
            'items' => ItemResource::collection($this->whenLoaded('items')),
            '_links' => [
                'self' => ['href' => url('/api/list'), 'method' => 'GET'],
                'add_item' => ['href' => url('/api/items'), 'method' => 'POST'],
            ],
        ];
    }
}
