<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Developer Job Platform</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px auto; max-width: 900px; color: #000; background: #fff; }
        h1 { font-size: 22px; margin: 0; }
        a { color: #000; }
        .nav { border-bottom: 1px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .nav span, .nav a, .nav form { margin-right: 10px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; font-size: 14px; vertical-align: top; }
        input, select, textarea { padding: 5px; width: 300px; }
        textarea { height: 100px; }
        label { display: block; margin-top: 10px; }
        button { padding: 5px 12px; cursor: pointer; }
        .msg { border: 1px solid #000; padding: 8px; margin: 10px 0; }
        .error { margin: 3px 0 0; font-size: 13px; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <div class="nav">
        <h1>Developer Job Platform</h1>
        <p>
        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }}@if(auth()->user()->post), {{ auth()->user()->post }}@endif)</span>
            @if (auth()->user()->isDeveloper())
                <a href="{{ route('jobs.index') }}">Jobs</a>
                <a href="{{ route('applications.index') }}">My Applications</a>
            @else
                <a href="{{ route('my-jobs.index') }}">My Jobs</a>
                <a href="{{ route('my-jobs.create') }}">Post a Job</a>
            @endif
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Sign Up</a>
        @endauth
        </p>
    </div>

    @if (session('success'))
        <div class="msg">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>
