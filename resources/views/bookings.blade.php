@extends('layouts.app')

@section('title', 'Bookings')

@section('content')

<style>
    .booking-container{
        color: whitesmoke;
        text-align: center;
        padding:50px;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
        height:80vh;
        overflow: auto;
    }

    .bold-line {
        display: block;
        width: 300px;
        height: 5px;
        background-color: whitesmoke;
        margin: 20px auto;
    }

    body {
            font-family: Arial, sans-serif;
        }

    .booking{
        background-image: url('/storage/assets/backgroundweb.jpg'); 
        background-size: 100%;
    }

    .booking h1{
        text-align: center;
        padding-top: 3rem;
    }

    .btn {
        background-color: #CC163A;
        color: white;
        padding: 10px 20px;
        font-size: 1rem;
        transition: background-color 0.3 ease;
    }

    .btn:hover{
        background-color: #a10e25;
    }
</style>

<div class="booking">
    <div class="container">
        <div class="booking-container">
            <h1>Bookings</h1>
            <div class="bold-line"></div>

            @auth
            @if(Auth::user()->role === 'admin')
                <h2>All Bookings</h2>
            @elseif (Auth::user()->role === 'member')
                <form action="{{ route('bookings.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <label for="outlet_id" class="form-label">Outlet</label>
                        <select name="outlet_id" id="outlet_id" class="form-select" required>
                            @foreach ($outlets as $outlet)
                                <option value="{{ $outlet->id }}">{{ $outlet->address }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date_time" class="form-label">Date and Time</label>
                        <input type="datetime-local" name="date_time" id="date_time" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="number_of_guests" class="form-label">Number of Guests</label>
                        <input type="number" name="number_of_guests" id="number_of_guests" class="form-control" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Booking</button>
                </form>
                <h2>Your Bookings</h2>
            @endif
            @endauth

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <br>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Outlet Address</th>
                        <th>Date-Time</th>
                        <th>Number of Guests</th>
                        <th>Booker</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->outlet->address }}</td>
                            <td>{{ $booking->date_time }}</td>
                            <td>{{ $booking->number_of_guests }}</td>
                            <td>{{ $booking->user->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection