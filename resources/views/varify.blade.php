@extends('layouts.app', ['title' => 'Verify Your Email'])

@section('content')
<form method="POST" action="{{ route('verify.code') }}">
    @csrf

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror
    <input type="text" name="code" placeholder="Verification Code">
    @error('code')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Verify</button>
</form>
@endsection