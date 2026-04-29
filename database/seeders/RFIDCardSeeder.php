<?php

namespace Database\Seeders;

use App\Models\RFIDCard;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'rfid_cards' table with sample RFID card data.
 *
 * This is used for generating mock RFID card codes for testing and
 * development purposes.
 */
class RFIDCardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        RFIDCard::factory()->count(10)->create();
    }
}