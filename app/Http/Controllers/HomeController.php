<?php

namespace App\Http\Controllers;
use App\Models\Fooditem;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
            /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
        $randomFoodItems = FoodItem::inRandomOrder()->take(3)->get();
        return view('home', ['randomFoodItems' => $randomFoodItems,]);
    }
}
