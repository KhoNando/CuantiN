<?php

namespace App\Http\Controllers;

use App\Models\Fooditem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FoodItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search query from the request
        $search = $request->input('search');

        // Query the FoodItem model
        $foodItems = FoodItem::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
        })->Paginate(6); // Paginate to show 6 items per page

        return view('menu', compact('foodItems', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->middleware('admin');
        $foods = Fooditem::all();
        return view('menu_create', compact('foods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|exists:food_items|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048', // Adjust validation as needed
        ]);

        if ($request->hasFile('image')){
            $file = $request->file('image');
            $imageName = $request->name . '_'. time() . '.' . $file->getClientOriginalExtension();
            Storage::putFileAs('food_images', $file, $imageName);

            $data = $request->all();
            $data['description'] = $request->description;
            $data['image'] = 'storage/food_images/'. $imageName;

            Fooditem::create($data);
        }

        return redirect()->route('menu.create')->with('success', 'Food item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FoodItem $foodItem)
    {
        return view('menu.show', compact('foodItem')); // Return view for a specific food item
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FoodItem $foodItem)
    {
        $this->middleware('admin');
        return view('menu_edit', compact('foodItem')); // Return view for editing
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FoodItem $foodItem)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'required|image|max:255',
        ]);

        if ($request->hasFile('image')){
            $file = $request->file('image');
            $imageName = $request->name . '_'. time() . '.' . $file->getClientOriginalExtension();
            Storage::putFileAs('food_images', $file, $imageName);

            $data = $request->all();
            $data['description'] = $request->description;
            $data['image'] = 'storage/food_images/'. $imageName;

            $foodItem->update($data); // Update the food item
        }


        return redirect()->route('menu.create')->with('success', 'Food item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FoodItem $foodItem)
    {
        $foodItem->delete(); // Delete the food item

        return redirect()->route('menu.index')->with('success', 'Food item deleted successfully.');
    }

}
