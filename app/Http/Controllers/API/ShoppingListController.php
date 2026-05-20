<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShoppingListResource;
use App\Models\ShoppingList;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShoppingListController extends Controller
{
    public function show(Request $request): ShoppingListResource|Response
    {
        $userId = $request->user()->id;

        $list = ShoppingList::query()
            ->select(['id', 'user_id', 'created_at', 'updated_at'])
            ->where('user_id', $userId)
            ->with([
                'items' => static fn ($query) => $query->select(['id', 'name', 'shopping_list_id']),
            ])
            ->first();

        if ($list === null) {
            return response()->json(['message' => 'Liste introuvable'], Response::HTTP_NOT_FOUND);
        }

        return new ShoppingListResource($list);
    }
}
