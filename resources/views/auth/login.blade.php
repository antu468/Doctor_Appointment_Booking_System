<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doctor Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex justify-center items-center">
        <div class="bg-white p-10 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-3xl font-bold text-center mb-6">Login</h2>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    Invalid email or password.
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Email Address</label>
                    <input type="email" name="email"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your email">
                </div>

                <div class="mb-6">
                    <label class="block mb-1 font-semibold">Password</label>
                    <input type="password" name="password"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter password">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Login
                </button>

                <p class="text-center mt-4">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 font-semibold">Sign Up</a>
                </p>
                <div class="text-right mb-4">
                    <a href="{{ route('password.request') }}" class="text-blue-600 font-semibold">
                        Forgot Password?
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>
