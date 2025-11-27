@extends('layouts.app', ['title' => 'Practical Test'])

@section('content')

<a href={{ route('user.register') }}> Register as User</a>
<a href={{ route('admin.register') }}> Register as admin</a>
<a href={{ route('login') }}>Login</a>

@endsection