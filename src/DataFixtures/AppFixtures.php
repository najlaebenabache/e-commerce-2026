<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = $this->createCategories($manager);
        $this->createProducts($manager, $categories);

        $manager->flush();
    }

    /** @return list<Category> */
    private function createCategories(ObjectManager $manager): array
    {
        $labels = ['Casques Audio', 'Écouteurs', 'Enceintes', 'Accessoires'];

        $created = [];
        foreach ($labels as $label) {
            $category = (new Category())->setName($label);
            $manager->persist($category);
            $created[] = $category;
        }

        return $created;
    }

    /** @param list<Category> $categories */
    private function createProducts(ObjectManager $manager, array $categories): void
    {
        $catalog = [
            [
                'name' => 'Sony WH-1000XM5',
                'price' => '349.99',
                'description' => 'Casque sans fil avec réduction de bruit leader du secteur.',
                'brand' => 'Sony',
                'color' => 'Noir',
                'connectivity' => 'Bluetooth 5.2',
                'batteryLife' => '30h',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 0,
            ],
            [
                'name' => 'Bose QuietComfort 45',
                'price' => '299.99',
                'description' => 'Confort légendaire avec une réduction de bruit exceptionnelle.',
                'brand' => 'Bose',
                'color' => 'Blanc',
                'connectivity' => 'Bluetooth 5.1',
                'batteryLife' => '24h',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 0,
            ],
            [
                'name' => 'Apple AirPods Pro',
                'price' => '279.99',
                'description' => 'Écouteurs intra-auriculaires avec réduction de bruit active.',
                'brand' => 'Apple',
                'color' => 'Blanc',
                'connectivity' => 'Bluetooth 5.3',
                'batteryLife' => '6h',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 1,
            ],
            [
                'name' => 'Samsung Galaxy Buds2',
                'price' => '149.99',
                'description' => 'Écouteurs compacts avec une qualité sonore remarquable.',
                'brand' => 'Samsung',
                'color' => 'Graphite',
                'connectivity' => 'Bluetooth 5.2',
                'batteryLife' => '5h',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 1,
            ],
            [
                'name' => 'JBL Charge 5',
                'price' => '189.99',
                'description' => 'Enceinte portable puissante et résistante à l\'eau.',
                'brand' => 'JBL',
                'color' => 'Bleu',
                'connectivity' => 'Bluetooth 5.1',
                'batteryLife' => '20h',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 2,
            ],
            [
                'name' => 'Marshall Stanmore III',
                'price' => '399.99',
                'description' => 'Enceinte bluetooth avec un design vintage iconique.',
                'brand' => 'Marshall',
                'color' => 'Noir',
                'connectivity' => 'Bluetooth 5.0',
                'batteryLife' => 'Secteur',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 2,
            ],
            [
                'name' => 'Câble USB-C Audio',
                'price' => '19.99',
                'description' => 'Câble adaptateur USB-C vers jack 3.5mm haute qualité.',
                'brand' => 'Generic',
                'color' => 'Noir',
                'connectivity' => 'Filaire',
                'batteryLife' => 'N/A',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 3,
            ],
            [
                'name' => 'Support Casque Bureau',
                'price' => '29.99',
                'description' => 'Support élégant en aluminium pour casque audio.',
                'brand' => 'Generic',
                'color' => 'Argent',
                'connectivity' => 'N/A',
                'batteryLife' => 'N/A',
                'imageUrl' => 'https://via.placeholder.com/300x300',
                'category' => 3,
            ],
        ];

        foreach ($catalog as $row) {
            $product = (new Product())
                ->setName($row['name'])
                ->setPrice($row['price'])
                ->setDescription($row['description'])
                ->setBrand($row['brand'])
                ->setColor($row['color'])
                ->setConnectivity($row['connectivity'])
                ->setBatteryLife($row['batteryLife'])
                ->setImageUrl($row['imageUrl'])
                ->setCategory($categories[$row['category']]);

            $manager->persist($product);
        }
    }
}
