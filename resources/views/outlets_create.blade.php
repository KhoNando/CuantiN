@extends('layouts.app')

@section('title', 'Add Outlets')

@section('content')

<style>
    .ctn {
        display: flex;
        justify-content: space-between;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .manageOutlet {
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

    .manageOutlet-container{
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

    .form-group{
        padding: 15px;
    }

    .form-group input,.form-group select,.form-group textarea{
        border: 1px solid #CC163A;
        border-radius: 3px;
        padding: 10px;
    }

    .error{
        text-align: justify;
    }

</style>

<div class="manageOutlet">
    <div class="manageOutlet-container">
        <h1>Manage Outlets</h1>
        <div class="bold-line"></div>
    </div>

    <div class="container ctn">
        <div class="left-section col-md-6">
            <div class="card mt-5" style="min-height:500px">
                <div class="card-header">Add New Outlet</div>
                <div class="card-body pt-5">
                    <form action="{{ route('outlets.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" id="address" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" name="city" id="city" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-group">
                                <label for="opening_time">Opening Time</label>
                                <input type="time" name="opening_time" id="opening_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb- 3">
                            <div class="form-group">
                                <label for="closing_time">Closing Time</label>
                                <input type="time" name="closing_time" id="closing_time" class="form-control" required>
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
                            <button type="submit" class="btn btn-success" style="width: 200px;">Add Outlet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="right-section col-md-6">
            <div class="card-header mt-5">Existing Outlets</div>
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>Address</th>
                        <th>Actions</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($outlets as $outlet)
                        <tr>
                            <td>{{ $outlet->address }}</td>
                            <td>
                                <a href="{{ route('outlets.edit', $outlet) }}" class="btn btn-warning">Edit</a>
                            </td>
                            <td>{{ $outlet->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection