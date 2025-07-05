<?php

namespace Modules\Admin\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Area\database\seeders\CitySeeder;
use Modules\Area\database\seeders\CountrySeeder;
use Modules\Area\database\seeders\StateSeeder;
use Modules\FAQs\database\seeders\FaqSeeder;
use Modules\FAQs\database\seeders\FaqTopicSeeder;
use Modules\Lesson\database\seeders\LessonSeeder;
use Modules\Topic\database\seeders\TopicSeeder;
use Modules\User\database\seeders\UserSeeder;

class AdminDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            CountrySeeder::class,
            StateSeeder::class,
            CitySeeder::class,
            FaqTopicSeeder::class,
            FaqSeeder::class,
            TopicSeeder::class,
            LessonSeeder::class,
        ]);
    }
}
