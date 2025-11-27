@extends('layouts.app', ['title' => 'Admin Registration'])

@section('content')
<form method="POST" action="{{ route('admin.register') }}">
    @csrf

    <input name="first_name" placeholder="First Name" value="{{ old('first_name') }}">
    @error('first_name')
        <p class="error">{{ $message }}</p>
    @enderror

    <input name="last_name" placeholder="Last Name" value="{{ old('last_name') }}">
    @error('last_name')
        <p class="error">{{ $message }}</p>
    @enderror

    <input name="email" type="email" placeholder="Email" value="{{ old('email') }}">
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror

    <input name="password" type="password" placeholder="Password">
    @error('password')
        <p class="error">{{ $message }}</p>
    @enderror
    <button type="submit">Register as Admin</button>
    <a href={{ route('home') }}>Go to Home Page</a>
</form>
@endsection