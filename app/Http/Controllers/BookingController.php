<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Check if the user is an admin
        if ($user->role === 'admin') {
            // Admins see all bookings

            $bookings = Booking::with('user', 'outlet')->get();
        } else {
            // Members see their own bookings
            $bookings = Booking::with('user', 'outlet')->where('user_id', $user->id)->get();

            // $bookings = Booking::with('user', 'outlet')->get();
        }
        $outlets = Outlet::all();
        return view('bookings', compact('bookings', 'outlets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookings_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|exists:user,id',
            'outlet_id' => 'required|exists:outlets,id',
            'date_time' => 'required|date',
            'number_of_guests' => 'required|integer|min:1',
        ]);

        // Create a new booking
        Booking::create([
            'user_id' => Auth::id(),
            'outlet_id' => $request->outlet_id,
            'date_time' => $request->date_time,
            'number_of_guests' => $request->number_of_guests,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
