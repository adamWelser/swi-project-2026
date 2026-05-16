<?php

namespace App\Http\Requests\Item;

use App\Services\FileStorageService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxKb = ((int) env('UPLOAD_MAX_MB', 16)) * 1024;

        return [
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'file' => ['sometimes', 'nullable', 'file', "max:$maxKb"],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $file = $this->file('file');
            if (! $file || ! $file->isValid()) {
                return;
            }
            if (! in_array($file->getMimeType(), FileStorageService::ALLOWED_MIME, true)) {
                $v->errors()->add('file', 'content type is not supported');
            }
        });
    }
}
