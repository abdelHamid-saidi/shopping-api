<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Models\ShoppingList;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ItemController extends Controller
{
    public function store(Request $request): ItemResource|Response
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:50'],
        ]);

        $user = $request->user();

        $list = ShoppingList::query()->firstOrCreate(
            ['user_id' => $user->id],
            []
        );

        $item = $list->items()->create([
            'name' => $validated['name'],
        ]);

        return (new ItemResource($item))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Item $item): ItemResource|Response
    {
        if (! $this->ownsItem($request, $item)) {
            return response()->json(['message' => 'Élément introuvable'], Response::HTTP_NOT_FOUND);
        }

        return new ItemResource($item);
    }

    public function update(Request $request, Item $item): ItemResource|Response
    {
        if (! $this->ownsItem($request, $item)) {
            return response()->json(['message' => 'Élément introuvable'], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:50'],
        ]);

        $item->update(['name' => $validated['name']]);

        return new ItemResource($item->fresh());
    }

    public function destroy(Request $request, Item $item): Response
    {
        if (! $this->ownsItem($request, $item)) {
            return response()->json(['message' => 'Élément introuvable'], Response::HTTP_NOT_FOUND);
        }

        $item->delete();

        return response()->noContent();
    }

    private function ownsItem(Request $request, Item $item): bool
    {
        $item->loadMissing('shoppingList:id,user_id');

        return $item->shoppingList !== null
            && (int) $item->shoppingList->user_id === (int) $request->user()->id;
    }
}
