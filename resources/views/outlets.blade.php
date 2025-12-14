@extends('layouts.app')

@section('title', 'outlets')

@section('content')

<style>
    .outlet-container{
        color: whitesmoke;
        text-align: center;
        padding:50px;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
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

    .outlet{
        background-image: url('/storage/assets/backgroundweb.jpg'); 
        background-size: 100%;
    }

    .outlet h1{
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

    .outlet-section .card {
        margin-bottom: 30px;
        border: 1px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 200px;
    }

    .outlet-section .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .outlet-section .card-body {
        padding: 15px;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

</style>
<div class="outlet">
    <div class="container">
        <div class="outlet-container">
            <h1>Outlets</h1>
            <div class="bold-line"></div>
            <form method="GET" action="{{ route('outlets.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search outlets by address or city..." value="{{ request('search') }}" style="height: 50px; width: 800px;">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
            </form>
        </div>

        <div class="outlet-section row pt-5">
            @foreach ($outlets as $outlet)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $outlet->address }}</h5>
                            <p class="card-text"><strong>City:</strong> {{ $outlet->city }}</p>
                            <p class="card-text"><strong>Opening Time:</strong> {{ $outlet->opening_time }}</p>
                            <p class="card-text"><strong>Closing Time:</strong> {{ $outlet->closing_time }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection