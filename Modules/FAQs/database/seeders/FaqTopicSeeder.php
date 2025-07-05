<?php

namespace Modules\FAQs\database\seeders;

use Illuminate\Database\Seeder;
use Modules\FAQs\App\Models\FaqTopic;

class FaqTopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $topics = [
            [
                'name_en' => 'Account Management',
                'name_sv' => 'Kontohantering',
                'name_de' => 'Kontoverwaltung',
                'name_nb' => 'Kontoadministrasjon',
                'name_nn' => 'Kontoadministrasjon',
                'name_da' => 'Kontoadministration',
                'name_fi' => 'Tilin hallinta',
            ],
            [
                'name_en' => 'Privacy and Security',
                'name_sv' => 'Sekretess och säkerhet',
                'name_de' => 'Datenschutz und Sicherheit',
                'name_nb' => 'Personvern og sikkerhet',
                'name_nn' => 'Personvern og tryggleik',
                'name_da' => 'Privatliv og sikkerhed',
                'name_fi' => 'Yksityisyys ja turvallisuus',
            ],
            [
                'name_en' => 'Posting Content',
                'name_sv' => 'Publicera innehåll',
                'name_de' => 'Inhalte veröffentlichen',
                'name_nb' => 'Publisere innhold',
                'name_nn' => 'Publisere innhald',
                'name_da' => 'Opslag af indhold',
                'name_fi' => 'Sisällön julkaiseminen',
            ],
            [
                'name_en' => 'Notifications',
                'name_sv' => 'Meddelanden',
                'name_de' => 'Benachrichtigungen',
                'name_nb' => 'Varsler',
                'name_nn' => 'Varslingar',
                'name_da' => 'Notifikationer',
                'name_fi' => 'Ilmoitukset',
            ],
            [
                'name_en' => 'Community Guidelines',
                'name_sv' => 'Gemenskapsriktlinjer',
                'name_de' => 'Gemeinschaftsrichtlinien',
                'name_nb' => 'Retningslinjer for fellesskapet',
                'name_nn' => 'Retningsliner for fellesskapet',
                'name_da' => 'Fællesskabsretningslinjer',
                'name_fi' => 'Yhteisön ohjeet',
            ],
        ];

        foreach ($topics as $topic) {
            FaqTopic::create([
                'en' => [
                    'name' => $topic['name_en'],
                ],
                'sv' => [
                    'name' => $topic['name_sv'],
                ],
                'de' => [
                    'name' => $topic['name_de'],
                ],
                'nb' => [
                    'name' => $topic['name_nb'],
                ],
                'nn' => [
                    'name' => $topic['name_nn'],
                ],
                'da' => [
                    'name' => $topic['name_da'],
                ],
                'fi' => [
                    'name' => $topic['name_fi'],
                ],
            ]);
        }
    }
}
