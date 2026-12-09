@extends('layout')

@section('content')
    <h2>Sign Up</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Name<br><input type="text" name="name" value="{{ old('name') }}"></label>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email<br><input type="email" name="email" value="{{ old('email') }}"></label>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password (min 6 characters)<br><input type="password" name="password"></label>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Confirm Password<br><input type="password" name="password_confirmation"></label>

        <label>I am a<br>
            <select name="role" id="role" onchange="togglePost()">
                <option value="developer" @selected(old('role') == 'developer')>Developer (looking for a job)</option>
                <option value="recruiter" @selected(old('role') == 'recruiter')>Recruiter (giving a job)</option>
            </select>
        </label>
        @error('role') <div class="error">{{ $message }}</div> @enderror

        <div id="post-box">
            <label>Your Post<br>
                <select name="post">
                    <option value="">-- select --</option>
                    @foreach ($posts as $p)
                        <option value="{{ $p }}" @selected(old('post') == $p)>{{ $p }}</option>
                    @endforeach
                </select>
            </label>
            @error('post') <div class="error">{{ $message }}</div> @enderror
        </div>

        <br>
        <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>

    <script>
        function togglePost() {
            document.getElementById('post-box').style.display =
                document.getElementById('role').value === 'developer' ? 'block' : 'none';
        }
        togglePost();
    </script>
@endsection
