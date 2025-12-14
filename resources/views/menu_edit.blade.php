@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')

<style>
    .ctn {
        display: flex;
        justify-content: center;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .editMenu{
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

    .editMenu-container{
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

<div class="editMenu">
    <div class="editMenu-container">
        <h1>Edit Menus</h1>
        <div class="bold-line"></div>
    </div>

    <div class="container ctn">
        <div class="col-md-6">
            <div class="card mt-5 mb-5 justify-content-center" style="min-height:500px">
                <div class="card-header">Edit Food</div>
                <div class="card-body pt-3">
                    <form action="{{ route('menu.update', $foodItem) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" id="type" class="form-select" required>
                                @php
                                    $foodTypes = ['Dimsum', 'Ala carte', 'Drink', 'Dessert'];
                                @endphp
                                <option value="" disabled {{ old('type', $foodItem->type) ? '' : 'selected' }}>Select Type</option>
                                @foreach($foodTypes as $type)
                                    <option value="{{ $type }}" {{ old('type', $foodItem->type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $foodItem->name) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $foodItem->description) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                            <label for="image" class="form-label" >Pilih Gambar:</label>
                            <input type="file" name="image" id="image" class="form-control" value="{{ old('image', $foodItem->image) }}" required>
                            
                            <div class="mt-5">
                                <img src="{{asset($foodItem->image)}}" alt="image" width="300" height="200">
                            </div>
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
                            <button type="submit" class="btn btn-success">Save changes</button>
                            <a href="{{ route('food_items.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

</div>


@endsection