<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CaseModelResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
{
    $requestedLocale = $request->query('lang', 'en');
    $t = method_exists($this->resource, 'translateStrict')
        ? $this->resource->translateStrict($requestedLocale)
        : [
            'title_practice' => $this->title_practice,
            'title_exam' => $this->title_exam,
            'description' => $this->description,
            'patient_prompt' => $this->patient_prompt,
            'condition_name' => $this->condition_name,
            'locale_used' => null,
        ];

    return [
        'id' => $this->id,
        'profession_id' => $this->profession_id,
        'training_type_id' => $this->training_type_id,
        'case_type_id' => $this->case_type_id,
        'specialty_id' => $this->specialty_id,
        'title_practice' => $t['title_practice'] ?? null,
        'title_exam' => $t['title_exam'] ?? null,
        'duration_minutes' => $this->duration_minutes,
        'preparation_minutes' => $this->preparation_minutes,
        'supports_guided' => $this->supports_guided,
        'enabled' => $this->enabled,
        'icon' => $this->icon,
        'icon_url' => $this->icon
            ? (str_starts_with($this->icon, 'http')
                ? $this->icon
                : (function () {
                    $disk = config('filesystems.default', 'public');
                    $diskConfig = config("filesystems.disks.$disk", []);
                    try {
                        // If disk is private (e.g., B2 private bucket), generate temporary URL
                        if (($diskConfig['visibility'] ?? 'public') === 'private' && ($diskConfig['driver'] ?? null) === 's3') {
                            return Storage::disk($disk)->temporaryUrl($this->icon, now()->addHours(2)); // 2h expiry
                        }
                        // For local public disk, return same-origin relative path to avoid hardcoded host/port (prevents CORS)
                        if ($disk === 'public') {
                            return '/storage/' . ltrim($this->icon, '/');
                        }
                        return Storage::disk($disk)->url($this->icon);
                    } catch (\Throwable $e) {
                        // Fallback to public disk if default disk URL fails
                        try {
                            return Storage::disk('public')->url($this->icon);
                        } catch (\Throwable $e2) {
                            return null;
                        }
                    }
                })())
            : null,
        // Novos campos:
        'patient_avatar_id' => $this->patient_avatar_id,
        'clinical_scene_id' => $this->clinical_scene_id,
        'outfit' => $this->outfit,
        'description' => $t['description'] ?? null,
        'patient_prompt' => $t['patient_prompt'] ?? null,
        'condition_name' => $t['condition_name'] ?? null,
        'checklist' => $this->checklist,
        'physical_exams' => $this->physical_exams,
        'settings' => $this->settings,
        'locale_used' => $t['locale_used'] ?? null,
    ];
}
}
