<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function recipes(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'KAZ-001',
                'title' => 'Бешбармак',
                'cuisine' => 'Казахская',
                'cook_time_min' => 120,
                'portions' => 6,
                'difficulty' => 3,
                'is_vegetarian' => false
            ],
            [
                'id' => 2,
                'code' => 'KAZ-002',
                'title' => 'Баурсаки',
                'cuisine' => 'Казахская',
                'cook_time_min' => 60,
                'portions' => 4,
                'difficulty' => 2,
                'is_vegetarian' => true
            ],
            [
                'id' => 3,
                'code' => 'ITA-003',
                'title' => 'Паста с томатами',
                'cuisine' => 'Итальянская',
                'cook_time_min' => 25,
                'portions' => 2,
                'difficulty' => 1,
                'is_vegetarian' => true
            ],
            [
                'id' => 4,
                'code' => 'GRE-004',
                'title' => 'Греческий салат',
                'cuisine' => 'Греческая',
                'cook_time_min' => 15,
                'portions' => 2,
                'difficulty' => 1,
                'is_vegetarian' => true
            ],
            [
                'id' => 5,
                'code' => 'JPN-005',
                'title' => 'Рис с овощами',
                'cuisine' => 'Японская',
                'cook_time_min' => 30,
                'portions' => 3,
                'difficulty' => 2,
                'is_vegetarian' => true
            ]
        ];
    }

    public function index(Request $request)
    {
        $recipes = collect($this->recipes());

        $search = $request->query('q');

        if ($search) {
            $recipes = $recipes->filter(
                fn ($r) => mb_stripos($r['title'], $search) !== false
            );
        }

        $sort = $request->query('sort', 'title');

        if (in_array($sort, ['title', 'cook_time_min', 'portions'])) {
            $recipes = $recipes->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Каталог рецептов',
            'recipes' => $recipes,
            'search' => $search,
            'sort' => $sort
        ]);
    }

    public function show(int $id)
    {
        $recipe = collect($this->recipes())->firstWhere('id', $id);

        abort_if(!$recipe, 404);

        return view('catalog.show', [
            'title' => $recipe['title'],
            'recipe' => $recipe
        ]);
    }

    public function byCode(string $code)
    {
        $recipe = collect($this->recipes())->firstWhere('code', $code);

        abort_if(!$recipe, 404);

        return view('catalog.show', [
            'title' => $recipe['title'],
            'recipe' => $recipe
        ]);
    }

    public function byCuisine(?string $cuisine = null)
    {
        $recipes = collect($this->recipes());

        if ($cuisine) {
            $recipes = $recipes->where('cuisine', $cuisine);
        }

        return view('catalog.index', [
            'title' => $cuisine ? "Рецепты: $cuisine" : 'Все кухни',
            'recipes' => $recipes,
            'search' => null,
            'sort' => 'title'
        ]);
    }
}