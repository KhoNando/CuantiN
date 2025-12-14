<?php

namespace App\Http\Controllers;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search query from the request
        $search = $request->input('search');

        // Query the Outlet model
        $outlets = Outlet::when($search, function ($query, $search) {
            return $query->where('address', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
        })->get(); // Get all outlets, you can use paginate() if needed

        return view('outlets', compact('outlets', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->middleware('admin');
        $outlets = Outlet::all(); // Fetch all outlets
        return view('outlets_create', compact('outlets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->middleware('admin');
        $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:50',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' =>'required|date_format:H:i|after:opening_time'
        ]);
        Outlet::create($request->all());

        // Redirect back with a success message
        return redirect()->route('outlets.create')->with('success', 'Outlet added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Outlet $outlet)
    {
        $this->middleware('admin');
        return view('outlets_edit', compact('outlet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Outlet $outlet)
    {
        $this->middleware('admin');
        $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
           'opening_time' => 'required|date_format:H:i',
            'closing_time' =>'required|date_format:H:i|after:opening_time'
        ]);
         // Update the outlet
        $outlet->update($request->all());
        return redirect()->route('outlets.create')->with('success', 'Outlet added successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}