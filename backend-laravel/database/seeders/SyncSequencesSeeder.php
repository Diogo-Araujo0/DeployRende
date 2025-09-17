<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyncSequencesSeeder extends Seeder
{
    public function run(): void
    {
        // Only run sequence synchronization on PostgreSQL connections
        try {
            $driver = DB::getPdo() ? DB::getPdo()->getAttribute(\PDO::ATTR_DRIVER_NAME) : DB::connection()->getDriverName();
        } catch (\Throwable $e) {
            $driver = DB::connection()->getDriverName();
        }

        if ($driver !== 'pgsql') {
            // nothing to do for non-postgres drivers
            return;
        }

        $tables = [
            'professions',
            'training_types',
            'case_types',
            'specialties',
            'cases',
        ];

        foreach ($tables as $table) {
            $sequence = $table . '_id_seq';
            $maxId = DB::table($table)->max('id') ?? 0;
            $newVal = $maxId > 0 ? $maxId : 1;
            DB::statement("SELECT setval('{$sequence}', {$newVal}, true)");
        }
    }
} 