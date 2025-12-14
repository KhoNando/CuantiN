@extends('layouts.app')

@section('title', 'menu')

@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
    }

    .menu{
        background-image: url('/storage/assets/backgroundweb.jpg'); 
        background-size: 100%;
    }

    .menu h1{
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

    .bold-line {
        display: block;
        width: 300px;
        height: 5px;
        background-color: whitesmoke;
        margin: 20px auto;
    }

    .menu-container{
        color: whitesmoke;
        text-align: center;
        padding:50px;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
    }
    
    .list-section .card {
        margin-bottom: 30px;
        border: 1px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 500px;
    }

    .list-section .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .list-section .card img {
        border-bottom: 1px solid #ddd;
        width: 100%;
        min-height: 300px;
        object-fit: cover;
        max-height: 300px;
    }

    .list-section .card-body {
        padding: 15px;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .list-section .card-title {
        font-size: 1.75rem;
        margin-bottom: 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: center;
    }

    .list-section .card-text {
        font-size: 1rem;
        text-align: justify;
        color: #777;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .pagination .page-item .page-link{
        color: #ffffff;
        background-color: #CC163A;
        border: 1px solid #CC163A;
    }

    .pagination .page-item.active .page-link{
        background-color: #a10e25;
        border-color: #a10e25;
    }

    .pagination .page-item .page-link:hover{
        background-color: #a10e25;
        border-color: #a10e25;
    }


</style>

<div class="menu">
    <div class="container">
        <div class="menu-container">
            <h1>Menu</h1>
            <div class="bold-line"></div>

            <form method="GET" action="{{ route('food_items.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search menu items..." value="{{ request('search') }}"  style="height: 50px; width: 800px;">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
            </form>
        </div>

        <div class="list-section row pt-5">
            @foreach ($foodItems as $foodItem)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ $foodItem->image }}" class="card-img-top" alt="{{ $foodItem->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $foodItem->name }}</h5>
                            <p class="card-text">{{ $foodItem->description }}</p>
                            <p class="card-text"><strong>Type:</strong> {{ $foodItem->type }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center">
            {{ $foodItems->links() }}
        </div>
    </div>
</div>
@endsection