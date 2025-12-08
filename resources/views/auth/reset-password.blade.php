<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex justify-center items-center">
        <div class="bg-white p-10 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-2xl font-bold text-center mb-6">Create New Password</h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" name="email" class="w-full border px-3 py-2 rounded"
                           placeholder="Enter your email" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">New Password</label>
                    <input type="password" name="password" class="w-full border px-3 py-2 rounded"
                           placeholder="New password" required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border px-3 py-2 rounded"
                           placeholder="Confirm password" required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</body>
</html>
