@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')

<h2>Welcome to the Dashboard</h2>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" style="
        padding: 8px 16px;
        background:#c0392b;
        color:white;
        border:none;
        border-radius:5px;
        cursor:pointer;">
        Logout
    </button>
</form>

@endsection