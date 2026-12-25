@extends('layout')

@section('title', 'Register')

@section('content')
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Register</h1>
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Name</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
        </div>
        <div class="mb-5">
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div class="mb-5">
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="password" name="password" type="password" required autocomplete="new-password">
        </div>
        <div class="mb-5">
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Confirm password</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
        <button class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700" type="submit">Register</button>
    </form>
    <p class="mt-5 text-center text-sm text-gray-600">Already registered? <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('login') }}">Login</a></p>
    </section>
@endsection
