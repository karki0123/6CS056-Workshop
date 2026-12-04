<x-layouts.app title="Login">
    <h1>Login</h1>

    @if ($errors->any())
        <div class="alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button type="submit" class="btn">Login</button>
        <a href="{{ route('register') }}" class="btn-secondary">Need an account? Register</a>
    </form>
</x-layouts.app>