<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

trait HasLocalizationHelper
{
    /**
     * Get translated text from CSV localization files
     *
     * @param string $key The localization key
     * @param string $locale The requested locale (e.g., 'en', 'pt', 'da')
     * @param string $default Default text if translation not found
     * @return string
     */
    protected function getLocalizedText(string $key, string $locale = 'en', string $default = ''): string
    {
        // Try to get from cache first
        $cacheKey = "localization:{$locale}:{$key}";
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        // Try dynamic CSV first, then static CSV
        $translation = $this->findTranslationInCSV($key, $locale, 'UIStrings_Dynamic.csv')
            ?? $this->findTranslationInCSV($key, $locale, 'UIStrings_Static.csv')
            ?? $default;

        // Only cache when we actually found a translation different from the provided default.
        // Caching the default fallback causes a missing-translation to be stored under a
        // locale key (e.g. caching the English default under `da`) which prevents later
        // CSV updates from taking effect until the cache expires.
        if ($translation !== $default) {
            Cache::put($cacheKey, $translation, 3600);
        }

        return $translation;
    }

    /**
     * Find translation in specific CSV file
     *
     * @param string $key
     * @param string $locale
     * @param string $filename
     * @return string|null
     */
    private function findTranslationInCSV(string $key, string $locale, string $filename): ?string
    {
        try {
            // The localization CSV files are stored under storage/app/localization/
            // Use direct filesystem access to avoid depending on the configured
            // Storage disk root (which may point to storage/app/private).
            $fullPath = storage_path('app/localization/' . $filename);

            if (!file_exists($fullPath)) {
                return null;
            }

            $csvContent = file_get_contents($fullPath);
            $lines = explode("\n", $csvContent);
            
            if (empty($lines)) {
                return null;
            }

            // Parse header to find language column
            $headers = str_getcsv($lines[0]);
            $keyColumnIndex = 0; // Assume first column is key
            $langColumnIndex = null;

            // Find the column for the requested language
            foreach ($headers as $index => $header) {
                $header = trim($header);
                
                // Match patterns like "English(en)", "Portuguese(pt)", "Danish(da)"
                if (preg_match('/.*\((' . preg_quote($locale, '/') . ')\)$/i', $header, $matches)) {
                    $langColumnIndex = $index;
                    break;
                }
                
                // Also try base language code (e.g., pt from pt)
                $baseLocale = explode('-', $locale)[0];
                if (preg_match('/.*\((' . preg_quote($baseLocale, '/') . ')\)$/i', $header, $matches)) {
                    $langColumnIndex = $index;
                    break;
                }
            }

            if ($langColumnIndex === null) {
                return null;
            }

            // Search for the key in the CSV
            for ($i = 1; $i < count($lines); $i++) {
                $line = trim($lines[$i]);
                if (empty($line)) {
                    continue;
                }

                $values = str_getcsv($line);
                
                if (isset($values[$keyColumnIndex]) && trim($values[$keyColumnIndex]) === $key) {
                    return isset($values[$langColumnIndex]) ? trim($values[$langColumnIndex]) : null;
                }
            }

            return null;
        } catch (\Exception $e) {
            \Log::warning("Failed to read localization from {$filename}: " . $e->getMessage());
            return null;
        }
    }
}
