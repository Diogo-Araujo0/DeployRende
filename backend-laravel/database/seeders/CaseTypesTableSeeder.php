<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to upload icon to B2 (fallback to public) and return stored path
        $storeIcon = function (?string $filename): ?string {
            if (!$filename) return null;
            $src = base_path('database/seeders/caseTypes/' . $filename);
            if (!is_file($src)) {
                return null;
            }
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $base = pathinfo($filename, PATHINFO_FILENAME);
            $slug = Str::slug($base);
            $dest = "case-types/icons/{$slug}.{$ext}";
            $bytes = @file_get_contents($src);
            if ($bytes === false) {
                return null;
            }
            $isLfsPointer = str_starts_with($bytes, 'version https://git-lfs.github.com/spec');
            if ($isLfsPointer) {
                $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8/5+hHgAH+wL+oM3bGQAAAABJRU5ErkJggg==');
                $ext = 'png';
                $dest = "case-types/icons/{$slug}.{$ext}";
            }
            $mime = match ($ext) {
                'png' => 'image/png',
                'jpg', 'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                default => 'application/octet-stream',
            };
            try {
                Storage::disk('public')->put($dest, $bytes, ['visibility' => 'public', 'ContentType' => $mime]);
                return $dest;
            } catch (\Throwable $e) {
                return null;
            }
        };

        // Base records with icon paths where available
        DB::table('case_types')->insert([
            [
                'id' => 1,
                'training_type_id' => 1, // OSCE Practice
                'supports_guided' => true,
                'enabled' => true,
                'icon' => $storeIcon('HistoryTaking.jpg'),
            ],
            [
                'id' => 2,
                'training_type_id' => 1, // OSCE Practice
                'supports_guided' => true,
                'enabled' => true,
                'icon' => $storeIcon('Clinical_Examination.jpg'),
            ],
        ]);

        // EN translations
        DB::table('case_type_translations')->insert([
            ['case_type_id' => 1, 'locale' => 'en', 'name' => 'history_taking'],
            ['case_type_id' => 2, 'locale' => 'en', 'name' => 'clinical_examination'],
        ]);

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('case_type_translations')->insert([
            ['case_type_id' => 1, 'locale' => 'pt', 'name' => 'anamnese'],
            ['case_type_id' => 1, 'locale' => 'da', 'name' => 'sygehistorie'],
        ]);
    }
}
