@extends('layouts.app')

@section('title', 'Add Menu')

@section('content')
<style>
    .ctn {
        display: flex;
        justify-content: space-between;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .manageMenu {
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

    .manageMenu-container{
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
    }

    .error{
        text-align: justify;
    }


</style>

<div class="manageMenu">
    <div class="manageMenu-container">
        <h1>Manage Menus</h1>
        <div class="bold-line"></div>
    </div>
    <div class="container ctn">
        <div class="left-section col-md-6">
            <div class="card mt-5" style="min-height:500px">
                <div class="card-header">Add New Menu</div>
                <div class="card-body pt-5">
                    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                                <label for="type" class="form-label">Type</label>
                                <select name="type" id="type" class="form-select" required>
                                        <option value="Dimsum">Dimsum</option>
                                        <option value="Ala carte">Ala carte</option>
                                        <option value="Drink">Drink</option>
                                        <option value="Dessert">Dessert</option>
                                </select>
                            </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" name="description" id="description" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" name="image" id="image" class="form-control" required>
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
                            <button type="submit" class="btn btn-success" style="width: 200px;">Add menu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="right-section col-md-6">
            <div class="card-header mt-5">Existing Menu</div>
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Actions</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foods as $food)
                        <tr>
                            <td>{{ $food->name }}</td>
                            <td>
                                <a href="{{ route('menu.edit', $food) }}" class="btn btn-warning">Edit</a>
                            </td>
                            <td>{{ $food->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection