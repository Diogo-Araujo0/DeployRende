<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Traits\HasLocalizationHelper;

class ProfessionListResource extends ResourceCollection
{
    use HasLocalizationHelper;
    
    public static $wrap = null;

    public function toArray($request)
    {
        $requestedLocale = $request->query('lang', 'en');

        return [
            'description' => $this->getLocalizedText('SelectProfessionDescription', $requestedLocale, 'Select your professional area to proceed:'),
            'professions' => $this->collection->map(function ($item) use ($requestedLocale) {
                $t = method_exists($item, 'translateStrict')
                    ? $item->translateStrict($requestedLocale)
                    : ['name' => $item->name, 'locale_used' => null];

                // Resolve signed or public URL for the icon like in Filament
                $path = $item->icon ?? null;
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
                            if ($disk === 'public') {
                                return '/storage/' . ltrim($path, '/');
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
                    'id' => $item->id,
                    'name' => $t['name'] ?? null,
                    'enabled' => $item->enabled,
                    'icon' => $item->icon,
                    'icon_url' => $iconUrl,
                    'locale_used' => $t['locale_used'] ?? null,
                ];
            }),
        ];
    }
} 