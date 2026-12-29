<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealController extends Controller
{
    public function index(): View
    {
        $meals = Meal::with('category')->get();
        $categories = Category::all();

        return view('meal.index', compact('meals', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Meal::create($validated);

        return redirect()->route('meals.index')
            ->with('success', 'Meal created successfully.');
    }

    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Meal deleted successfully.');
    }
}
