@extends('layouts.layouts')

@section('content')

   <div class="container col-6 mt-5 border p-5 bg-light">
    <h1 class="m-2 text-center p-2 fw-bold" >Login Form</h1>
    <form action="/home" method="post">
        @csrf

        <div class="mb-3">
            <input type="text" placeholder="User Name" class="form-control" name="username">
        </div>
        <div class="mb-3">
            <input type="email" placeholder="User Email" class="form-control" name="email">
        </div>
        <div class="mb-3">
            <input type="text" placeholder="User City" class="form-control" name="city">
        </div>
        <div class="">
            <button class="btn btn-primary">Save</button>
        </div>
    </form></div>
    
@endsection