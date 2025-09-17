<?php

namespace App\Models\Traits;

use Illuminate\Support\Collection;

trait HasTranslations
{
    // Note: Fallback candidate logic removed. Strict locale only.

    /**
     * Resolve translated fields as array with metadata.
     * Requires the model to define:
     *  - translations() relationship
     *  - protected array $translatable listing translatable fields
     */
    /**
     * Deprecated: kept for backward compatibility in admin UI.
     * Now behaves strictly identical to translateStrict (no fallback).
     */
    public function translateFor(string $requestedLocale = 'en', string $fallbackLocale = 'en'): array
    {
        return $this->translateStrict($requestedLocale);
    }

    /**
     * Strict translation resolver: only returns values for the EXACT requested locale.
     * - No base language or fallback resolution.
     * - If no translation exists for the exact locale, returns nulls for translatable fields.
     * - Includes minimal metadata for debugging/inspection.
     */
    public function translateStrict(string $requestedLocale): array
    {
        if (!method_exists($this, 'translations')) {
            return [];
        }

        $requestedLocale = trim($requestedLocale);

        $translations = $this->relationLoaded('translations')
            ? $this->getRelation('translations')
            : $this->translations()->get();
        if (!$translations instanceof Collection) {
            $translations = collect($translations);
        }

        $match = $translations->firstWhere('locale', $requestedLocale);

        $fields = property_exists($this, 'translatable') ? (array) $this->translatable : [];
        $data = [];
        foreach ($fields as $field) {
            $data[$field] = $match?->{$field} ?? null;
        }

        $data['locale_used'] = $match ? $requestedLocale : null;

        return $data;
    }
}
