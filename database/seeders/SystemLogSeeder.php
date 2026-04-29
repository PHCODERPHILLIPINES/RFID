<?php

namespace Database\Seeders;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'system_logs' table with sample log entries.
 *
 * This is for generating mock log data for testing and development purposes,
 * assuming that user records already exist.
 */
class SystemLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Only seed logs if users exist to avoid foreign key constraints
        if (User::count() > 0) {
            SystemLog::factory()->count(10)->create();
        }
    }
}