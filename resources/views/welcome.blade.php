@extends('layout')

@section('title', 'Welcome')

@section('content')
    <h1>Training Institute Management</h1>
    <p>Manage courses and students for the training institute.</p>

    @guest
        <p><a class="button" href="{{ route('register') }}">Create an account</a></p>
    @endguest

    @auth
        <p><a class="button" href="{{ route('courses.index') }}">View courses</a></p>
    @endauth
@endsection
