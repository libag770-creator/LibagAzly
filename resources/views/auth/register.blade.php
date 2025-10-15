<x-layout>
    <h2>Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input name="name" placeholder="Name" value="{{ old('name') }}" required>
        @error('name') <div>{{ $message }}</div> @enderror

        <input name="email" placeholder="Email" value="{{ old('email') }}" required>
        @error('email') <div>{{ $message }}</div> @enderror

        <input type="password" name="password" placeholder="Password" required>
        @error('password') <div>{{ $message }}</div> @enderror

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <a href="{{ route('login.form') }}">Already have an account? Login</a>
</x-layout>
