<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainCourses = Category::firstOrCreate(['name' => 'Main Courses']);
        $drinks = Category::firstOrCreate(['name' => 'Drinks']);
        $desserts = Category::firstOrCreate(['name' => 'Desserts']);

        $meals = [
            ['name' => 'Grilled Chicken', 'price' => 12.50, 'category_id' => $mainCourses->id],
            ['name' => 'Beef Steak', 'price' => 18.75, 'category_id' => $mainCourses->id],
            ['name' => 'Orange Juice', 'price' => 3.50, 'category_id' => $drinks->id],
            ['name' => 'Cola', 'price' => 2.25, 'category_id' => $drinks->id],
            ['name' => 'Chocolate Cake', 'price' => 6.50, 'category_id' => $desserts->id],
            ['name' => 'Ice Cream', 'price' => 4.75, 'category_id' => $desserts->id],
        ];

        foreach ($meals as $meal) {
            Meal::firstOrCreate(
                [
                    'name' => $meal['name'],
                    'category_id' => $meal['category_id'],
                ],
                ['price' => $meal['price']]
            );
        }
    }
}
