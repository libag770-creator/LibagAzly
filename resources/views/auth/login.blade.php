<x-layout>
    <h2>Login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input name="email" placeholder="Email" value="{{ old('email') }}" required>
        @error('email') <div>{{ $message }}</div> @enderror

        <input type="password" name="password" placeholder="Password" required>
        @error('password') <div>{{ $message }}</div> @enderror

        <button type="submit">Login</button>
    </form>

    <a href="{{ route('register.form') }}">Don't have an account? Register</a>
</x-layout>
