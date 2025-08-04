<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 to-purple-800 px-4 py-12">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-8 py-10 space-y-6">
                <!-- Judul -->
                <div class="text-center">
                    <h2 class="text-3xl font-extrabold text-gray-800">Sign In</h2>
                    <p class="text-sm text-gray-500">Enter your credentials to continue</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="text-green-600 text-center text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Error Validation -->
                @if ($errors->any())
                    <div class="mb-4 text-red-600 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400 shadow-sm transition" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400 shadow-sm transition" />
                            <button type="button" id="togglePassword" class="absolute right-3 top-2.5 text-gray-500 hover:text-gray-800">
                                👁️
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center text-sm text-gray-600">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2">Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Forgot?</a>
                    </div>

                    <!-- Submit -->
                    <div>
                        <button type="submit"
                            class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition duration-300 shadow">
                            Sign In
                        </button>
                    </div>
                </form>

                <!-- Register -->
                <div class="text-center text-sm text-gray-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Register</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Toggle Password Script -->
    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.textContent = type === "password" ? "👁️" : "🙈";
        });
    </script>
</x-guest-layout>
