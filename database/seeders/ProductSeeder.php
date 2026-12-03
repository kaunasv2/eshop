<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // fish (3)
            [
                'title' => 'Neoninė tetra (Paracheirodon innesi)',
                'description' => 'Taiki būrinė gėlavandenė žuvis, puikiai tinkanti apželdintiems bendriems akvariumams.',
                'arrival_date' => '2026-11-20',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 2.40,
                'stock' => 120,
                'category' => 'fish',
            ],
            [
                'title' => 'Mėlynasis ramirezas (Mikrogeophagus ramirezi)',
                'description' => 'Spalvingas nykštukinis cichlidas, mėgstantis švarų, šiltą vandenį ir ramius kaimynus.',
                'arrival_date' => '2026-11-28',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 9.80,
                'stock' => 24,
                'category' => 'fish',
            ],
            [
                'title' => 'Rausvanosė barbusa (Puntius denisonii)',
                'description' => 'Judri ir ryškiaspalvė būrinė žuvis, kuriai rekomenduojamas erdvesnis akvariumas.',
                'arrival_date' => '2026-11-29',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 8.50,
                'stock' => 18,
                'category' => 'fish',
            ],

            // plants (5)
            [
                'title' => 'Anubias barteri ant natūralios šakos',
                'description' => 'Ištvermingas akvariuminis augalas, pritvirtintas prie medžio; gerai auga esant silpnam ar vidutiniam apšvietimui.',
                'arrival_date' => '2026-11-22',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 11.50,
                'stock' => 35,
                'category' => 'plants',
            ],
            [
                'title' => 'Javos samana (Taxiphyllum barbieri)',
                'description' => 'Lengvai auginama samana, tinkanti dekoracijoms, šakoms ar mailiaus slėptuvėms.',
                'arrival_date' => '2026-11-26',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 5.90,
                'stock' => 42,
                'category' => 'plants',
            ],
            [
                'title' => 'Valisnerija spiralinė (Vallisneria spiralis)',
                'description' => 'Greitai augantis foninis augalas, suteikiantis akvariumui natūralaus gylio.',
                'arrival_date' => '2026-11-27',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 4.20,
                'stock' => 50,
                'category' => 'plants',
            ],
            [
                'title' => 'Kriptokorina Vendto (Cryptocoryne wendtii)',
                'description' => 'Kompaktiškas vidurinės zonos augalas su rudai žaliais lapeliais, gerai prisitaikantis prie įvairių sąlygų.',
                'arrival_date' => '2026-12-01',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 6.80,
                'stock' => 28,
                'category' => 'plants',
            ],
            [
                'title' => 'Amazonės kardalapis (Echinodorus grisebachii)',
                'description' => 'Klasikinis akvariuminis augalas su plačiais lapais, padedantis palaikyti vandens kokybę.',
                'arrival_date' => '2026-12-02',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 7.60,
                'stock' => 0,
                'category' => 'plants',
            ],

            // equipment (7)
            [
                'title' => 'Išorinis kanistrinis filtras, 1200 L/h',
                'description' => 'Tylus išorinis filtras su kelių pakopų mechaniniu ir biologiniu filtravimu akvariumams iki 350 l.',
                'arrival_date' => '2026-11-18',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 89.00,
                'stock' => 14,
                'category' => 'equipment',
            ],
            [
                'title' => 'LED akvariumo šviestuvas, 60 cm',
                'description' => 'Energiją taupantis pilno spektro apšvietimas augalams ir natūralioms spalvoms išryškinti.',
                'arrival_date' => '2026-11-24',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 46.50,
                'stock' => 19,
                'category' => 'equipment',
            ],
            [
                'title' => 'Automatinis vandens šildytuvas, 150 W',
                'description' => 'Tikslų temperatūros palaikymą užtikrinantis šildytuvas su apsaugos nuo perkaitimo funkcija.',
                'arrival_date' => '2026-12-15',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 23.90,
                'stock' => 0,
                'category' => 'equipment',
            ],
            [
                'title' => 'Orapūtė akvariumui su dviem išėjimais',
                'description' => 'Kompaktiškas kompresorius vandens aeracijai ir deguonies lygio palaikymui.',
                'arrival_date' => '2026-12-02',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 18.40,
                'stock' => 30,
                'category' => 'equipment',
            ],
            [
                'title' => 'Skaitmeninis akvariumo termometras',
                'description' => 'Tikslus ir lengvai įskaitomas termometras su greitu temperatūros rodmenų atnaujinimu.',
                'arrival_date' => '2026-12-02',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 9.50,
                'stock' => 44,
                'category' => 'equipment',
            ],
            [
                'title' => 'Automatinė žuvų šėrykla',
                'description' => 'Programuojama šėrykla reguliariam pašaro dozavimui išvykus ar kasdienei rutinai.',
                'arrival_date' => '2026-12-03',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 29.90,
                'stock' => 15,
                'category' => 'equipment',
            ],
            [
                'title' => 'Sifonas gruntui valyti su pompa',
                'description' => 'Patogus sifonas daliniam vandens keitimui ir nešvarumų iš grunto siurbimui.',
                'arrival_date' => '2026-12-03',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 14.20,
                'stock' => 26,
                'category' => 'equipment',
            ],

            // food (2)
            [
                'title' => 'Spirulinos mikrogranulės, 100 g',
                'description' => 'Kasdienis pašaras su spirulina ir vitaminais, ryškinantis žuvų spalvas ir palaikantis gyvybingumą.',
                'arrival_date' => '2026-11-25',
                'location' => 'Žuvų g. 54, Vilnius',
                'price' => 7.90,
                'stock' => 60,
                'category' => 'food',
            ],
            [
                'title' => 'Dribsniai tropinėms žuvims, 250 ml',
                'description' => 'Subalansuotas pašaras kasdieniam šėrimui, lengvai virškinamas ir nedrumstantis vandens.',
                'arrival_date' => '2026-11-21',
                'location' => 'J. Akvalango g. 78B, Kaunas',
                'price' => 6.40,
                'stock' => 45,
                'category' => 'food',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['title' => $product['title']],
                $product
            );
        }
    }
}
