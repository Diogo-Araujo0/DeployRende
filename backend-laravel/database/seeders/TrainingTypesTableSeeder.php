<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainingTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to upload icon to B2 (fallback to public) and return stored path
        $storeIcon = function (string $filename): ?string {
            $src = base_path('database/seeders/trainingTypes/' . $filename);
            if (!is_file($src)) {
                return null;
            }
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $base = pathinfo($filename, PATHINFO_FILENAME);
            $slug = Str::slug($base);
            $dest = "training-types/icons/{$slug}.{$ext}";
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
                Storage::disk('public')->put($dest, $bytes, ['visibility' => 'public', 'ContentType' => $mime]);
                return $dest;
            } catch (\Throwable $e) {
                return null;
            }
        };

        // Insert exactly one record per image present in database/seeders/trainingTypes/
        DB::table('training_types')->insert([
            [
                'id' => 1,
                'profession_id' => 1,
                'type' => 'practice',
                'enabled' => true,
                'icon' => $storeIcon('OSCEPractice.jpg'),
            ],
            [
                'id' => 2,
                'profession_id' => 1,
                'type' => 'practice',
                'enabled' => true,
                'icon' => $storeIcon('SOEPractice.jpg'),
            ],
            [
                'id' => 3,
                'profession_id' => 1,
                'type' => 'practice',
                'enabled' => true,
                'icon' => $storeIcon('OSCE_SOE_EXAM.jpg'),
            ],
        ]);

        // EN translations
        DB::table('training_type_translations')->insert([
            ['training_type_id' => 1, 'locale' => 'en', 'name' => 'OSCE Practice'],
            ['training_type_id' => 2, 'locale' => 'en', 'name' => 'SOE Practice'],
            ['training_type_id' => 3, 'locale' => 'en', 'name' => 'OSCE & SOE Exam'],
        ]);

        // Additional translations for the first record (id=1) - standardized locales
        DB::table('training_type_translations')->insert([
            ['training_type_id' => 1, 'locale' => 'pt', 'name' => 'OSCE - Prática'],
            ['training_type_id' => 1, 'locale' => 'da', 'name' => 'OSCE Øvelse'],
        ]);
    }
}
