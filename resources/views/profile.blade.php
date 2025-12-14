@extends('layouts.app')

@section('title', 'profile')

@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
    }

    .profile {
        background-image: url('/storage/assets/backgroundweb.jpg');
        background-size: 100%;
    }

    .profile-section {
        text-align: center;
        padding: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .profile-section .card {
        border-bottom: 1px solid #ddd;
        object-fit: cover;
    }

    .card-header, .card-body {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .card-body p{
        font-size: 1rem;
        text-align: justify;
    }

    .card-header {
        font-size: 2.5rem;
        font-weight: bold;
        background-color: #CC163A;
        color: whitesmoke;
    }

    .profile-photo{
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 3px solid black;
        object-fit: cover;
    }

    .profile-photo-container{
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100px;
    }

</style>

<div class="profile">
    <div class="container profile-section">
        <div class="row no-gutters">
            <div class="col-md-6">
                <img src="/storage/assets/ProfileBackground.jpeg" alt="Login page" style="width:400px; height: 500px;">
            </div>
            <div class="col-md-6">
                <div class="card" style="height: 500px;">
                    <div class="card-header mb-5">Profile</div>
                    <div class="profile-photo-container">
                    @if ($user->role === 'admin') 
                        <img src="{{ asset('/storage/assets/AdminProfile.jpeg') }}" class="profile-photo" alt="Profile Picture"> 
                    @elseif ($user->role === 'member') 
                        <img src="{{ asset('/storage/assets/MemberProfile.jpeg') }}" class="profile-photo" alt="Profile Picture"> 
                    @endif
                        
                    </div>
                    <div class="card-body pt-5">
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Phone Number:</strong> {{ $user->phone_number }}</p>
                        <p><strong>Joining Date:</strong> {{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    
</div>
@endsection