<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $meals = Meal::with('category')->get();

        return view('home', compact('meals'));
    }
}
