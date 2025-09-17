<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CaseTypeResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $requestedLocale = $request->query('lang', 'en');
        $t = method_exists($this->resource, 'translateStrict')
            ? $this->resource->translateStrict($requestedLocale)
            : ['name' => $this->name, 'description' => $this->description, 'locale_used' => null];

        // Resolve signed or public URL for the icon
        $path = $this->icon ?? null;
        $iconUrl = null;
            if ($path) {
                $disk = config('filesystems.default', 'public');
                $cacheKey = 'icon_url:' . $disk . ':' . sha1($path);
                $ttl = now()->addHour();
                $iconUrl = Cache::remember($cacheKey, $ttl, function () use ($path, $disk) {
                    try {
                        $diskConfig = config("filesystems.disks.{$disk}", []);
                        if ((($diskConfig['visibility'] ?? 'public') === 'private') && (($diskConfig['driver'] ?? null) === 's3')) {
                            return Storage::disk($disk)->temporaryUrl($path, now()->addHours(2));
                        }
                        return Storage::disk($disk)->url($path);
                    } catch (\Throwable $e) {
                        try {
                            return Storage::disk('public')->url($path);
                        } catch (\Throwable $e2) {
                            return null;
                        }
                    }
                });
            }

        return [
            'id' => $this->id,
            'training_type_id' => $this->training_type_id,
            'name' => $t['name'] ?? null,
            'description' => $t['description'] ?? null,
            'enabled' => $this->enabled,
            'icon' => $this->icon,
            'icon_url' => $iconUrl,
            'locale_used' => $t['locale_used'] ?? null,
        ];
    }
}
