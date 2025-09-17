<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SpecialtiesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to upload icon to B2 (fallback to public) and return stored path
        $storeIcon = function (?string $filename): ?string {
            if (!$filename) return null;
            $src = base_path('database/seeders/specialties/' . $filename);
            if (!is_file($src)) {
                return null;
            }
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $base = pathinfo($filename, PATHINFO_FILENAME);
            $slug = Str::slug($base);
            $dest = "specialties/icons/{$slug}.{$ext}";
            // Read file bytes
            $bytes = @file_get_contents($src);
            if ($bytes === false) {
                return null;
            }
            // Detect Git LFS pointer (text starting with version https://git-lfs.github.com/spec)
            $isLfsPointer = str_starts_with($bytes, 'version https://git-lfs.github.com/spec');
            if ($isLfsPointer) {
                // Skip uploading pointer files; leave icon as null so UI doesn't show an empty image
                return null;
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

        // Base records without translatable fields (set icons where available)
        DB::table('specialties')->insert([
            [
                'id' => 1,
                'case_type_id' => 1, // history_taking
                'enabled' => true,
                'icon' => $storeIcon('Cardiology_.png'),
            ],
            [
                'id' => 2,
                'case_type_id' => 1, // history_taking
                'enabled' => true,
                'icon' => $storeIcon('Pulmonology.png'),
            ],
            [
                'id' => 3,
                'case_type_id' => 1, // history_taking
                'enabled' => true,
                'icon' => $storeIcon('Dermatology.png'),
            ],
            [
                'id' => 4,
                'case_type_id' => 1, // history_taking
                'enabled' => true,
                'icon' => $storeIcon('Gastroenterology_.png'),
            ],
            [
                'id' => 5,
                'case_type_id' => 1, // history_taking
                'enabled' => true,
                'icon' => $storeIcon('Neurology.png'),
            ],
        ]);

        // EN translations
        DB::table('specialty_translations')->insert([
            ['specialty_id' => 1, 'locale' => 'en', 'name' => 'Cardiology'],
            ['specialty_id' => 2, 'locale' => 'en', 'name' => 'Pulmonology'],
            ['specialty_id' => 3, 'locale' => 'en', 'name' => 'Dermatology'],
            ['specialty_id' => 4, 'locale' => 'en', 'name' => 'Gastroenterology'],
            ['specialty_id' => 5, 'locale' => 'en', 'name' => 'Neurology'],
        ]);

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('specialty_translations')->insert([
            ['specialty_id' => 1, 'locale' => 'pt', 'name' => 'Cardiologia'],
            ['specialty_id' => 1, 'locale' => 'da', 'name' => 'Kardiologi'],
        ]);
    }
}