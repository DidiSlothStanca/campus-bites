<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuCatalogSeeder extends Seeder
{
    /**
     * Each stall has its own menu catalog so the canteens do not all show
     * the exact same list of dishes.
     *
     * @var array<string, array<int, array{name: string, category: string, price: int}>>
     */
    private const CATALOGS = [
        'kantin-pojok' => [
            ['name' => 'Nasi Goreng Pojok Spesial', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Mawut Goreng Pojok', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Ayam Geprek Sambal Bawang', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Ayam Penyet Sambal Terasi', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Seblak Pedas Komplit', 'category' => 'Main Meals', 'price' => 11000],
            ['name' => 'Indomie Goreng Spesial', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Nasi Telor Bakar Pedas', 'category' => 'Main Meals', 'price' => 9000],
            ['name' => 'Kwetiau Goreng Pedas', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Soto Tauco Pojok', 'category' => 'Main Meals', 'price' => 11000],
            ['name' => 'Tempeh Mendoan Pojok', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Cireng Sambal Rujak', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Pangsit Goreng Pedas', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Tahu Crispy Sambal', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Sosis Bakar Pedas', 'category' => 'Snacks', 'price' => 6000],
            ['name' => 'Bakwan Sayur Renyah', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Es Teh Manis Jumbo', 'category' => 'Drinks', 'price' => 3000],
            ['name' => 'Es Jeruk Segar', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Good Day Freeze', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Nutrisari Jeruk', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Kopi Hitam', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Air Mineral 600ml', 'category' => 'Drinks', 'price' => 4000],
        ],
        'kantin-bu-lilik' => [
            ['name' => 'Soto Betawi Bu Lilik', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Nasi Lengko Bu Lilik', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Nasi Omlet Rumahan', 'category' => 'Main Meals', 'price' => 9000],
            ['name' => 'Gado-Gado Bu Lilik', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Ketoprak Bu Lilik', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Mie Ayam Bu Lilik', 'category' => 'Main Meals', 'price' => 9000],
            ['name' => 'Bakso Sapi Kuah', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Nasi Rames Ayam Kampung', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Nasi Sayur Lodeh', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Bakwan Sayur Bu Lilik', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Tahu Isi Goreng', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Tempe Mendoan Bu Lilik', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Martabak Telur Mini', 'category' => 'Snacks', 'price' => 8000],
            ['name' => 'Pangsit Rebus', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Siomay Bandung', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Es Teh Manis Rumahan', 'category' => 'Drinks', 'price' => 3000],
            ['name' => 'Es Jeruk Peras', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Susu Dancow', 'category' => 'Drinks', 'price' => 7000],
            ['name' => 'Kopi Tubruk', 'category' => 'Drinks', 'price' => 4000],
            ['name' => 'Es Beng-Beng', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Air Mineral Botol', 'category' => 'Drinks', 'price' => 4000],
        ],
        'kantin-family' => [
            ['name' => 'Chicken Katsu Rice Bowl', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Chicken Fillet Sambal Matah', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Nasi Goreng Family', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Mie Goreng Family', 'category' => 'Main Meals', 'price' => 11000],
            ['name' => 'Ayam Bakar Madu', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Nasi Omlet Keju', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Kwetiau Siram Ayam', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Chicken Sambal Matah Rice', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Spicy Chicken Wings Rice', 'category' => 'Main Meals', 'price' => 15000],
            ['name' => 'Siomay Family', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Batagor Family', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Kentang Goreng', 'category' => 'Snacks', 'price' => 8000],
            ['name' => 'Chicken Pangsit', 'category' => 'Snacks', 'price' => 6000],
            ['name' => 'Sosis Bakar Family', 'category' => 'Snacks', 'price' => 6000],
            ['name' => 'Tahu Crispy Family', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Es Lemon Tea', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Milo', 'category' => 'Drinks', 'price' => 7000],
            ['name' => 'Es Beng-Beng Family', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Jeruk Family', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Susu Family', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Air Mineral Family', 'category' => 'Drinks', 'price' => 4000],
        ],
        'kantin-pakde' => [
            ['name' => 'Chicken Katsu Original', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Chicken Katsu Curry', 'category' => 'Main Meals', 'price' => 16000],
            ['name' => 'Chicken Katsu Sambal', 'category' => 'Main Meals', 'price' => 15000],
            ['name' => 'Chicken Fillet Crispy', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Ayam Geprek Pakde', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Ayam Penyet Pakde', 'category' => 'Main Meals', 'price' => 14000],
            ['name' => 'Nasi Goreng Katsu', 'category' => 'Main Meals', 'price' => 15000],
            ['name' => 'Mie Katsu Spesial', 'category' => 'Main Meals', 'price' => 15000],
            ['name' => 'Chicken Wings Geprek', 'category' => 'Main Meals', 'price' => 15000],
            ['name' => 'Cireng Crispy', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Tahu Crispy Pakde', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Sosis Bakar Pakde', 'category' => 'Snacks', 'price' => 6000],
            ['name' => 'Siomay Pakde', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Pangsit Goreng Pakde', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Bakwan Sayur Pakde', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Es Teh Manis Pakde', 'category' => 'Drinks', 'price' => 3000],
            ['name' => 'Es Jeruk Pakde', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Good Day Pakde', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Es Kopi Susu Pakde', 'category' => 'Drinks', 'price' => 6000],
            ['name' => 'Es Nutrisari Pakde', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Air Mineral Pakde', 'category' => 'Drinks', 'price' => 4000],
        ],
    ];

    /**
     * Descriptions per category keep the cards informative without repeating
     * the exact same sentence for every dish.
     *
     * @var array<string, string>
     */
    private const CATEGORY_NOTES = [
        'Main Meals' => 'A hearty portion cooked to order for a full class day.',
        'Snacks' => 'A crisp, savory bite made fresh for a quick break.',
        'Drinks' => 'Chilled and refreshing to pair with your meal.',
    ];

    public function run(): void
    {
        Canteen::query()->orderBy('id')->each(function (Canteen $canteen) {
            $catalog = self::CATALOGS[$canteen->slug] ?? [];

            foreach ($catalog as $item) {
                $menu = Menu::updateOrCreate(
                    [
                        'canteen_id' => $canteen->id,
                        'name' => $item['name'],
                    ],
                    [
                        'category' => $item['category'],
                        'description' => $item['name'] . ' — ' . self::CATEGORY_NOTES[$item['category']],
                        'price' => $item['price'],
                    ]
                );

                if ($menu->wasRecentlyCreated) {
                    $stock = $menu->id % 13 === 0 ? 0 : 8 + ($menu->id % 9) * 2;

                    $menu->update([
                        'stock' => $stock,
                        'is_available' => $stock > 0,
                    ]);
                }
            }
        });
    }
}
