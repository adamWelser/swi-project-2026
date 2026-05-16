<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

class ItemService
{
    public function __construct(private readonly FileStorageService $storage)
    {
    }

    public function all(): Collection
    {
        return Item::orderBy('uid')->get();
    }

    public function find(int $id): Item
    {
        return Item::findOrFail($id);
    }

    public function create(string $name, string $description, UploadedFile $file): Item
    {
        $stored = $this->storage->store($file);

        $contentType = (string) $file->getMimeType();
        $shortType = $contentType
            ? substr($contentType, strrpos($contentType, '/') + 1)
            : 'bin';

        return Item::create([
            'name' => $name,
            'description' => $description,
            'file_name' => $file->getClientOriginalName(),
            'content_type' => strtolower($shortType),
            'file_path' => $stored,
            'file_size' => $file->getSize(),
        ]);
    }

    public function update(int $id, ?string $name, ?string $description, ?UploadedFile $file): Item
    {
        $item = $this->find($id);

        if ($name !== null && $name !== '') {
            $item->name = $name;
        }

        if ($description !== null && $description !== '') {
            $item->description = $description;
        }

        if ($file !== null) {
            $this->storage->delete($item->file_path);

            $stored = $this->storage->store($file);
            $contentType = (string) $file->getMimeType();
            $shortType = $contentType ? substr($contentType, strrpos($contentType, '/') + 1) : 'bin';

            $item->file_name = $file->getClientOriginalName();
            $item->content_type = strtolower($shortType);
            $item->file_path = $stored;
            $item->file_size = $file->getSize();
        }

        $item->save();

        return $item;
    }

    public function delete(int $id): void
    {
        $item = $this->find($id);
        $this->storage->delete($item->file_path);
        $item->delete();
    }
}
