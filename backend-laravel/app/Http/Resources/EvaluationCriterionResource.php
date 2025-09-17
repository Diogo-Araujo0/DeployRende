<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluationCriterionResource extends JsonResource
{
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
            : [
                'name' => $this->name,
                'description' => $this->description,
                'locale_used' => null,
            ];

        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $t['name'] ?? null,
            'description' => $t['description'] ?? null,
            'enabled' => $this->enabled,
            'locale_used' => $t['locale_used'] ?? null,
        ];
    }
}
