@extends('layouts.app')

@section('title', 'Edit Outlet')

@section('content')

<style>
    .ctn {
        display: flex;
        justify-content: center;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .editOutlet{
        background-image: url('/storage/assets/backgroundweb.jpg');
        background-size: 100%;
        
    }

    .left-section{
        flex: 2;
        margin-right: 20px;
    }

    .right-section{
        flex: 3;
        margin-left: 20px;
    }

    .editOutlet-container{
        color: whitesmoke;
        text-align: center;
        padding:40px;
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

    .card-header, .card-body {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .card-header {
        font-size: 2.5rem;
        font-weight: bold;
        background-color: #CC163A;
        color: whitesmoke;
    }

    .btn-container{
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .error{
        text-align: justify;
    }
</style>

<div class="editOutlet">
    <div class="editOutlet-container">
        <h1>Edit Outlet</h1>
        <div class="bold-line"></div>
    </div>

    <div class="container ctn">
        <div class="col-md-6">
            <div class="card mt-5 mb-5 justify-content-center" style="min-height:500px">
                <div class="card-header">Edit Outlet</div>
                <div class="card-body pt-3">
                    <form action="{{ route('outlets.update', $outlet) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $outlet->address) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $outlet->city) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="opening_time">Opening Time</label>
                                <input type="time" name="opening_time" id="opening_time" class="form-control" value="{{ old('opening_time', date('H:i', strtotime($outlet->opening_time))) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="closing_time">Closing Time</label>
                                <input type="time" name="closing_time" id="closing_time" class="form-control" value="{{ old('closing_time', date('H:i', strtotime($outlet->closing_time))) }}" required>
                            </div>
                        </div>

                        <div class="error">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        </div>

                        <div class="btn-container">
                            <button type="submit" class="btn btn-success">Update Outlet</button>
                            <a href="{{ route('outlets.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

</div>
@endsection
