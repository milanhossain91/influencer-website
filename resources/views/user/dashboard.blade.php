@extends('layouts.app')

@section('title', 'My Account')

@section('content')
    <div class="container my-5">
        <h1>My Account</h1>
        <p>Welcome, {{ auth()->user()->name ?? auth()->user()->email }}.</p>
        <p>This is your account dashboard. Add account-related content here.</p>
    </div>
@endsection
