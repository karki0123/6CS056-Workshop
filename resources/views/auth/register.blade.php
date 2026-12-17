<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <x-form-input
                name="name"
                type="text"
                label="Name"
                required
                autofocus
            />

            <x-form-input
                name="email"
                type="email"
                label="Email"
                required
            />

            <x-form-input
                name="password"
                type="password"
                label="Password"
                required
            />

            <x-form-input
                name="password_confirmation"
                type="password"
                label="Confirm Password"
                required
            />

            <div class="mt-6 flex flex-col gap-4">
                <x-button type="submit" class="w-full">
                    Register
                </x-button>

                <p class="text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                        Login
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-layouts.app>