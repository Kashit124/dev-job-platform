@extends('layout')

@section('content')
    <h2>Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email<br><input type="email" name="email" value="{{ old('email') }}"></label>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password<br><input type="password" name="password"></label>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <br><br>
        <button type="submit">Login</button>
    </form>
    <p>New user? <a href="{{ route('register') }}">Sign Up</a></p>
@endsection
