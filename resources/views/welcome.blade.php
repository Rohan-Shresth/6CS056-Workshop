@extends('layout')

@section('title', 'Welcome')

@section('content')
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
    <h1 class="text-3xl font-bold tracking-tight">Training Institute Management</h1>
    <p class="mt-3 text-gray-600">Manage courses and students for the training institute.</p>

    @guest
        <p class="mt-6"><a class="inline-block rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700" href="{{ route('register') }}">Create an account</a></p>
    @endguest

    @auth
        <p class="mt-6"><a class="inline-block rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700" href="{{ route('courses.index') }}">View courses</a></p>
    @endauth
    </section>
@endsection
