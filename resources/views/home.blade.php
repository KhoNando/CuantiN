@extends('layouts.app')

@section('title','home')

@section('content')
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .website{
            background-image: url('/storage/assets/backgroundweb.jpg'); 
            background-size: 100%;
        }

        .hero-section {
            color: white;
            text-align: center;
            padding: 100px;
            background-image: url('/storage/assets/Chinese-food-2.jpg');
            background-repeat: no-repeat; 
            background-size: cover; 
            background-position: center;
            width: 100%;
            box-sizing: border-box;
        }

        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }
        .hero-section .btn {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            font-size: 1rem;
            transition: background-color 0.3 ease;
        }

        .hero-section .btn:hover{
            background-color: #a10e25;
        }

        .about-section {
            text-align: center;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .about-section img{
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
        
        .about-section h3{ 
            font-size: 3rem;
            color: #F5F5DC;
            font-family: 'Noto Serif SC', serif;
        }

        .about-section p{
            font-size: 1.5rem;
            color: #F5F5DC;
            font-family: 'Noto Serif SC', serif;
        }

        .menu-section {
            color: whitesmoke;
            text-align: center;
            padding: 100px;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
        }

        .menu-section h1{
            font-size: 4rem;
            color: white;
            font-weight: bold;
        }

        .bold-line {
            display: block;
            width: 100px;
            height: 5px;
            background-color: white;
            margin: 20px auto;
        }
        
        .menu-section .card {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 500px;
        }

        .menu-section .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .menu-section .card img {
            border-bottom: 1px solid #ddd;
            width: 100%;
            min-height: 300px;
            object-fit: cover;
            max-height: 300px;
        }

        .menu-section .card-body {
            padding: 15px;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .menu-section .card-title {
            font-size: 1.75rem;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .menu-section .card-text {
            font-size: 1rem;
            text-align: justify;
            color: #777;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .contact-section{
            color: white;
            text-align: center;
            padding: 100px;
            background-image: url('/storage/assets/Booking.jpeg');
            background-repeat: no-repeat; 
            background-size: cover; 
            background-position: center;
            width: 100%;
            box-sizing: border-box;
        }

        .contact-section .btn {
            background-color: #dc3545;
            padding: 10px 20px;
            font-size: 1rem;
            transition: background-color 0.3 ease;
        }

        .contact-section .btn:hover{
            background-color: #a10e25;
        }
        

        .contact-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .contact-section p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .contact { 
            display: flex;
            flex-direction: column;
            align-items: center
        } 

        .contact p { 
            color: white; 
            font-size: 20px; 
            margin-right: 15px; 
        } 
        
        .contact p:hover { 
            color: #1abc9c; 
        }


</style>
<div class="website">
    <div class= "container-sm">
        <div class="hero-section mb-5">
            <h1>
                Discover CuantiN
            </h1>
            <p>
                Discover the modern, authentic flavors of CuantiN, where our culinary journey began in 1975. Experience the perfect blend of tradition and innovation that has delighted diners for decades.
            </p>
            <a class="btn fw-bold" href="/menu">
                Explore Our Menu
            </a>
        </div>
        <div class="about-section fw-bold mb-5">
            <div class="col-md-6" style="width: 550px; justify-content: center;">
                <h3>About Us</h3> 
                <hr>
                <p>Our restaurant offers the finest dining experience with a variety of delicious dishes crafted by our expert chefs. Come and enjoy a meal in our cozy and welcoming atmosphere.</p>
            </div>
            <div class="col-md-6">
                <img src="/storage/assets/AboutUs.jpg" style="width: 500px; height: 600px;" alt="About Us">
            </div>
        </div>
        <div class="menu-section pt-5">
            <h1>Menu Highlights</h1>
            <div class="bold-line"></div>
            <div class="row pt-5">
                @foreach($randomFoodItems as $item)
                    <div class="col-md-4">
                        <div class="card">
                            <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->name }}">
                            <div class="card-body">
                                <h4 class="card-title">{{ $item->name }}</h4>
                                <p class="card-text">{{ $item->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="contact-section">
            <h1>
                Contact Us
            </h1>
            <div class="bold-line"></div>
            <div class="contact">
                <p><i class="bi bi-telephone-fill"></i> Phone: (+62) 852-18291928</p>
                <p><i class="bi bi-envelope-fill"></i> Email: cuantin@restaurant.com</p> 
            </div>
            <a class="btn fw-bold" href="/bookings">
                Make a Reservation
            </a>
        </div>
        <br>
        <br>
        <br>
    </div>
</div>

@endsection
