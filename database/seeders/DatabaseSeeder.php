<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\database\seeders\AdminSeeder;
use Modules\Admin\database\seeders\RolesSeeder;
use Modules\Area\database\seeders\CitySeeder;
use Modules\Area\database\seeders\CountrySeeder;
use Modules\Area\database\seeders\StateSeeder;
use Modules\FAQs\database\seeders\FaqSeeder;
use Modules\FAQs\database\seeders\FaqTopicSeeder;
use Modules\User\database\seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            AdminSeeder::class,
            // CountrySeeder::class,
            // StateSeeder::class,
            // CitySeeder::class,
            UserSeeder::class,
            FaqTopicSeeder::class,
            FaqSeeder::class
        ]);
    }
}