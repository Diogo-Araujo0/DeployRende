<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfessionsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to upload icon to B2 (fallback to public) and return stored path
        $storeIcon = function (string $filename): ?string {
            $src = base_path('database/seeders/professions/' . $filename);
            if (!is_file($src)) {
                return null;
            }
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $base = pathinfo($filename, PATHINFO_FILENAME);
            $slug = Str::slug($base);
            $dest = "professions/icons/{$slug}.{$ext}";
            $bytes = @file_get_contents($src);
            if ($bytes === false) {
                return null;
            }
            $isLfsPointer = str_starts_with($bytes, 'version https://git-lfs.github.com/spec');
            if ($isLfsPointer) {
                return null;
            }
            $mime = match ($ext) {
                'png' => 'image/png',
                'jpg', 'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                default => 'application/octet-stream',
            };
            try {
                // Store locally under storage/app/public so it is available during local development
                Storage::disk('public')->put($dest, $bytes, ['visibility' => 'public', 'ContentType' => $mime]);
                return $dest;
            } catch (\Throwable $e) {
                return null;
            }
        };

        // Base records with icon paths (when available)
        DB::table('professions')->insert([
            [
                'id' => 1,
                'enabled' => true,
                'icon' => $storeIcon('medical.jpg'),
            ],
            [
                'id' => 2,
                'enabled' => false,
                'icon' => $storeIcon('Dental.jpg'),
            ],
            [
                'id' => 3,
                'enabled' => true,
                'icon' => $storeIcon('nursing.jpg'),
            ],
        ]);

        // EN translations
        DB::table('profession_translations')->insert([
            ['profession_id' => 1, 'locale' => 'en', 'name' => 'Medical'],
            ['profession_id' => 2, 'locale' => 'en', 'name' => 'Dental'],
            ['profession_id' => 3, 'locale' => 'en', 'name' => 'Nursing'],
        ]);

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('profession_translations')->insert([
            ['profession_id' => 1, 'locale' => 'pt', 'name' => 'Medicina'],
            ['profession_id' => 1, 'locale' => 'da', 'name' => 'Lægevidenskab'],
        ]);
    }
}
