<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <x-form-input
                name="email"
                type="email"
                label="Email"
                required
                autofocus
            />

            <x-form-input
                name="password"
                type="password"
                label="Password"
                required
            />

            <div class="mt-6 flex flex-col gap-4">
                <x-button type="submit" class="w-full">
                    Login
                </x-button>

                <p class="text-center text-sm text-gray-600">
                    Need an account?
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                        Register
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-layouts.app>