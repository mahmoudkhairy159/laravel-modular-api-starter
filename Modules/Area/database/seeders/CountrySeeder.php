<?php

namespace Modules\Area\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Area\App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = database_path('data/countries.json');
        $batchSize = 100; // Adjust this to a suitable batch size

        // Read the file and decode the JSON
        $countries = json_decode(file_get_contents($filePath), true);

        collect($countries)
            ->chunk($batchSize)
            ->each(function ($chunk) {
                foreach ($chunk as $country) {
                    Country::create([
                        'code' => $country['iso2'],
                        'phone_code' => $country['phone_code'],
                        'longitude' => $country['longitude'],
                        'latitude' => $country['latitude'],
                        'geometry' => $country['geometry'],

                        'en' => [
                            'name' => $country['translations']['en'] ?? $country['name'],
                            'nationality' => $country['nationality'],

                        ],

                        'de' => [
                            'name' => $country['translations']['de'] ?? $country['name'],
                            'nationality' => $country['nationality_de'],

                        ],
                        'sv' => [
                            'name' => $country['translations']['sv'] ?? $country['name'],
                            'nationality' => $country['nationality'],
                        ],
                        'da' => [
                            'name' => $country['translations']['da'] ?? $country['name'],
                            'nationality' => $country['nationality'],
                        ],

                        'nn' => [
                            'name' => $country['translations']['nn'] ?? $country['name'],
                            'nationality' => $country['nationality'],
                        ],

                        'nb' => [
                            'name' => $country['translations']['nb'] ?? $country['name'],
                            'nationality' => $country['nationality'],
                        ],


                        'fi' => [
                            'name' => $country['translations']['fi'] ?? $country['name'],
                            'nationality' => $country['nationality'],
                        ],

                    ]);
                }
            });
    }

}