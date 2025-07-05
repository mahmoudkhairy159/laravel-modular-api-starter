<?php

namespace Modules\FAQs\database\seeders;

use Illuminate\Database\Seeder;

class FAQsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $this->call([
            FaqTopicSeeder::class,
            FaqSeeder::class,

         ]);
    }
}
