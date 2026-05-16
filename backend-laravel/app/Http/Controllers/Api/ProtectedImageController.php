<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FileStorageService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class ProtectedImageController extends Controller
{
    public function __construct(private readonly FileStorageService $storage)
    {
    }

    public function show(string $filename): BinaryFileResponse|Response
    {
        // Prevent path traversal
        if (str_contains($filename, '/') || str_contains($filename, '\\') || str_contains($filename, '..')) {
            return response('', 400);
        }

        $path = $this->storage->path($filename);

        if ($path === null) {
            return response('', 404);
        }

        return response()->file($path, [
            'Content-Disposition' => (new ResponseHeaderBag())
                ->makeDisposition('inline', $filename),
        ]);
    }
}
