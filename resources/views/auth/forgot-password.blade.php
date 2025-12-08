<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex justify-center items-center">
        <div class="bg-white p-10 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Email Address</label>
                    <input type="email" name="email" class="w-full border px-3 py-2 rounded"
                           placeholder="Enter your email" required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Send Reset Link
                </button>

                <p class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Back to Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
