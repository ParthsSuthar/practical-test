@extends('layouts.app', ['title' => 'Admin Login'])

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <input name="email" type="email" placeholder="Email" value="{{ old('email') }}">
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror
    <input name="password" type="password" placeholder="Password">
    @error('password')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Login</button>
</form>
@endsection