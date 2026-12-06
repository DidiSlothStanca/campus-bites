<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuRating;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuMediaSeeder extends Seeder
{
    /**
     * Seed a three-photo gallery and a handful of sample ratings for every menu.
     */
    public function run(): void
    {
        MenuRating::where('rater_token', 'like', 'seed-%')->delete();

        Menu::query()->orderBy('id')->each(function (Menu $menu) {
            $images = $this->imagesFor($menu->name, $menu->category);

            $menu->images()->delete();

            foreach ($images as $index => $image) {
                $menu->images()->create([
                    'path' => 'images/menus/' . $image . '.jpg',
                    'sort_order' => $index,
                ]);
            }

            $menu->update([
                'image_url' => 'images/menus/' . $images[0] . '.jpg',
            ]);

            $ratingCount = 4 + ($menu->id % 3);
            $ratingBase = 3 + (($menu->id + 1) % 3);
            $ratingPattern = [0, 1, 0, -1, 1, 0];

            for ($index = 0; $index < $ratingCount; $index++) {
                MenuRating::updateOrCreate(
                    [
                        'menu_id' => $menu->id,
                        'rater_token' => 'seed-' . substr(hash('sha256', $menu->id . '-' . $index), 0, 40),
                    ],
                    [
                        'rating' => max(1, min(5, $ratingBase + $ratingPattern[$index % count($ratingPattern)])),
                    ]
                );
            }
        });
    }

    /**
     * @return array<int, string>
     */
    private function imagesFor(string $name, string $category): array
    {
        $name = Str::lower($name);

        if ($category === 'Main Meals') {
            return $this->mainMealImages($name);
        }

        if ($category === 'Snacks') {
            return $this->snackImages($name);
        }

        if ($category === 'Drinks') {
            return $this->drinkImages($name);
        }

        return ['main-1', 'main-4', 'main-3'];
    }

    /**
     * @return array<int, string>
     */
    private function mainMealImages(string $name): array
    {
        if (Str::contains($name, ['omelet', 'omelette', 'omlet', 'telor', 'egg rice'])) {
            return ['main-4', 'main-1', 'main-3'];
        }

        if (Str::contains($name, ['nasi goreng', 'mawut'])) {
            return ['main-1', 'main-4', 'main-3'];
        }

        if (Str::contains($name, ['soto', 'bakso'])) {
            return ['main-5', 'main-3', 'main-1'];
        }

        if (Str::contains($name, ['mie', 'kwetiau', 'tek-tek', 'indomie', 'noodle'])) {
            return ['main-6', 'main-5', 'main-4'];
        }

        if (Str::contains($name, ['gado', 'lengko', 'ketoprak'])) {
            return ['main-3', 'main-1', 'main-4'];
        }

        if (Str::contains($name, ['katsu', 'fillet', 'geprek', 'bakar', 'penyet', 'gizzard', 'liver', 'chicken'])) {
            return ['main-2', 'main-1', 'main-4'];
        }

        if (Str::contains($name, ['seblak'])) {
            return ['main-5', 'main-6', 'main-3'];
        }

        return ['main-1', 'main-4', 'main-3'];
    }

    /**
     * @return array<int, string>
     */
    private function snackImages(string $name): array
    {
        if (Str::contains($name, ['mendoan', 'tempeh'])) {
            return ['snack-mendoan', 'snack-bakwan', 'snack-tahu'];
        }

        if (Str::contains($name, ['bakwan', 'fritter'])) {
            return ['snack-bakwan', 'snack-mendoan', 'snack-tahu'];
        }

        if (Str::contains($name, ['tofu', 'tahu'])) {
            return ['snack-tahu', 'snack-bakwan', 'snack-mendoan'];
        }

        if (Str::contains($name, ['cireng', 'tapioca'])) {
            return ['snack-cireng', 'snack-bakwan', 'snack-pangsit'];
        }

        if (Str::contains($name, ['pangsit', 'dumpling'])) {
            return ['snack-pangsit', 'snack-batagor', 'snack-siomay'];
        }

        if (Str::contains($name, ['batagor'])) {
            return ['snack-batagor', 'snack-siomay', 'snack-pangsit'];
        }

        if (Str::contains($name, ['siomay'])) {
            return ['snack-siomay', 'snack-batagor', 'snack-pangsit'];
        }

        if (Str::contains($name, ['sosis', 'sausage'])) {
            return ['snack-sosis', 'snack-martabak', 'snack-pangsit'];
        }

        if (Str::contains($name, ['martabak'])) {
            return ['snack-martabak', 'snack-bakwan', 'snack-sosis'];
        }

        return ['snack-bakwan', 'snack-mendoan', 'snack-pangsit'];
    }

    /**
     * @return array<int, string>
     */
    private function drinkImages(string $name): array
    {
        if (Str::contains($name, ['orange', 'jeruk'])) {
            return ['drink-4', 'drink-3', 'drink-6'];
        }

        if (Str::contains($name, ['tea', 'teh'])) {
            return ['drink-6', 'drink-3', 'drink-4'];
        }

        if (Str::contains($name, ['milk', 'dancow', 'susu'])) {
            return ['drink-2', 'drink-6', 'drink-4'];
        }

        if (Str::contains($name, ['coffee', 'kopi'])) {
            return ['drink-2', 'drink-6', 'drink-3'];
        }

        if (Str::contains($name, ['good day', 'freeze'])) {
            return ['drink-2', 'drink-4', 'drink-6'];
        }

        if (Str::contains($name, ['chocolate', 'beng-beng', 'coklat'])) {
            return ['drink-2', 'drink-6', 'drink-4'];
        }

        if (Str::contains($name, ['nutrisari', 'fruit'])) {
            return ['drink-4', 'drink-3', 'drink-6'];
        }

        if (Str::contains($name, ['water', 'mineral'])) {
            return ['drink-3', 'drink-4', 'drink-6'];
        }

        return ['drink-6', 'drink-4', 'drink-3'];
    }
}
