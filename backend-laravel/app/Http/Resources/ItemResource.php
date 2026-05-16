<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uid' => $this->uid,
            'name' => $this->name,
            'description' => $this->description,
            'fileName' => $this->file_name,
            'contentType' => $this->content_type,
            'filePath' => $this->file_path,
            'fileSize' => $this->file_size,
        ];
    }
}
