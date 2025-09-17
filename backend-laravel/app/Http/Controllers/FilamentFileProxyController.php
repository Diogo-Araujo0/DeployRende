<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class FilamentFileProxyController
{
    /**
     * Stream a file from a storage disk to the browser (same-origin) so Filament
     * previews don't hit CORS or auth issues when loading from private buckets.
     * The $encodedPath is base64url-encoded to allow slashes.
     */
    public function show(Request $request, string $disk, string $encodedPath)
    {
        // Only allow authenticated users (Filament guards will already be applied if route middleware set)
        $path = base64_decode(strtr($encodedPath, ['-' => '+', '_' => '/']));
        if ($path === false) {
            abort(400);
        }

        $disk = $disk ?: config('filesystems.default', 'public');

        if (!array_key_exists($disk, config('filesystems.disks', []))) {
            abort(404);
        }

        try {
            if (!Storage::disk($disk)->exists($path)) {
                abort(404);
            }

            $stream = Storage::disk($disk)->readStream($path);
            if ($stream === false) {
                abort(404);
            }

            $mime = Storage::disk($disk)->mimeType($path) ?? 'application/octet-stream';

            return Response::stream(function () use ($stream) {
                fpassthru($stream);
            }, 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=3600',
                // Same-origin proxy; CORS header not strictly necessary but safe for debug
                'Access-Control-Allow-Origin' => '*',
            ]);
        } catch (\Throwable $e) {
            report($e);
            abort(500);
        }
    }
}
