@extends('layouts.master')
 
@section('title', 'Register Page')
 
@section('content')
<h1>Register Page</h1>
 
<form action="/register" method="POST">
    @csrd
    <div>
        <label for="">Name:</label>
        <input type="text" name="name">
    </div>
 
    <div>
        <label for="">Email:</label>
        <input type="email" name="email">
    </div>
 
    <div>
        <label for="">Password:</label>
        <input type="password" name="password">
    </div>
 
    <div>
        <label for="">Confirm your Password:</label>
        <input type="password" name="password_confirmation">
    </div>
 
    <button type="submit">Register</button>
</form>
 
@endsection