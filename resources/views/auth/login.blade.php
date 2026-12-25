@extends('layout')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <div class="field">
            <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        </div>
        <button class="button" type="submit">Login</button>
    </form>
@endsection
