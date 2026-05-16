<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ItemController extends Controller
{
    public function __construct(private readonly ItemService $items)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return ItemResource::collection($this->items->all());
    }

    public function show(int $id): ItemResource
    {
        return new ItemResource($this->items->find($id));
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = $this->items->create(
            $request->string('name')->toString(),
            $request->string('description')->toString(),
            $request->file('file'),
        );

        return (new ItemResource($item))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(UpdateItemRequest $request, int $id): ItemResource
    {
        $item = $this->items->update(
            $id,
            $request->filled('name') ? $request->string('name')->toString() : null,
            $request->filled('description') ? $request->string('description')->toString() : null,
            $request->file('file'),
        );

        return new ItemResource($item);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->items->delete($id);

        return response()->json(['message' => 'deleted']);
    }
}
