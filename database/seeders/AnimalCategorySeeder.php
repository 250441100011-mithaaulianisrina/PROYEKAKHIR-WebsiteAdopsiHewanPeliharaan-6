<?php

namespace Database\Seeders;

use App\Models\AnimalCategory;
use App\Models\AnimalType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnimalCategorySeeder extends Seeder
{
    public function run(): void
    {
        $animalData = [
            'Mamalia' => [
                'description' => 'Hewan menyusui yang umum dipelihara sebagai hewan pendamping.',
                'types' => [
                    'Kucing',
                    'Anjing',
                    'Kelinci',
                    'Hamster',
                    'Marmut',
                    'Landak Mini',
                    'Sugar Glider',
                    'Chinchilla',
                    'Ferret',
                    'Gerbil',
                    'Tikus Hias',
                    'Mencit Hias',
                    'Tupai',
                    'Lainnya',
                ],
            ],

            'Burung' => [
                'description' => 'Berbagai jenis burung yang dapat dipelihara.',
                'types' => [
                    'Lovebird',
                    'Kenari',
                    'Merpati',
                    'Kakatua',
                    'Parkit',
                    'Cockatiel',
                    'Beo',
                    'Murai Batu',
                    'Cucak Ijo',
                    'Pleci',
                    'Perkutut',
                    'Jalak',
                    'Nuri',
                    'Burung Hantu',
                    'Lainnya',
                ],
            ],

            'Reptil' => [
                'description' => 'Hewan melata yang dipelihara sebagai hewan eksotis.',
                'types' => [
                    'Kura-kura',
                    'Iguana',
                    'Leopard Gecko',
                    'Bearded Dragon',
                    'Ular',
                    'Bunglon',
                    'Monitor Lizard',
                    'Tokek',
                    'Kadal',
                    'Lainnya',
                ],
            ],

            'Ikan' => [
                'description' => 'Berbagai jenis ikan hias air tawar maupun air laut.',
                'types' => [
                    'Ikan Cupang',
                    'Ikan Koi',
                    'Ikan Mas Koki',
                    'Ikan Guppy',
                    'Ikan Molly',
                    'Ikan Platy',
                    'Ikan Manfish',
                    'Ikan Arwana',
                    'Ikan Louhan',
                    'Ikan Discus',
                    'Ikan Neon Tetra',
                    'Ikan Oscar',
                    'Ikan Badut',
                    'Ikan Komet',
                    'Lainnya',
                ],
            ],

            'Amfibi' => [
                'description' => 'Hewan yang umumnya hidup di lingkungan air dan darat.',
                'types' => [
                    'Katak',
                    'Kodok',
                    'Axolotl',
                    'Salamander',
                    'Lainnya',
                ],
            ],

            'Invertebrata' => [
                'description' => 'Hewan tidak bertulang belakang yang dapat dipelihara.',
                'types' => [
                    'Tarantula',
                    'Kelomang',
                    'Siput Hias',
                    'Bekicot',
                    'Kaki Seribu',
                    'Kepiting Hias',
                    'Udang Hias',
                    'Kupu-kupu',
                    'Serangga Hias',
                    'Lainnya',
                ],
            ],
        ];

        foreach ($animalData as $categoryName => $categoryData) {
            $categorySlug = Str::slug($categoryName);

            $category = AnimalCategory::updateOrCreate(
                ['slug' => $categorySlug],
                [
                    'name' => $categoryName,
                    'description' => $categoryData['description'],
                    'is_active' => true,
                ]
            );

            foreach ($categoryData['types'] as $typeName) {
                $typeSlug = Str::slug($categoryName . '-' . $typeName);

                AnimalType::updateOrCreate(
                    ['slug' => $typeSlug],
                    [
                        'animal_category_id' => $category->id,
                        'name' => $typeName,
                        'description' => null,
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command->info('Data kategori dan jenis hewan berhasil ditambahkan.');
    }
}
