<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Doctor Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex justify-center items-center">
        <div class="bg-white p-10 rounded-xl shadow-xl w-full max-w-md">
            <h2 class="text-3xl font-bold text-center mb-6">Create an Account</h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your name">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter your email">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Password</label>
                    <input type="password" name="password"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter password">
                </div>

                <div class="mb-6">
                    <label class="block mb-1 font-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Confirm password">
                </div>
                
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Account Type</label>
                    <select name="role" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="user" {{ old('role', 'user') == 'user' ? 'selected' : '' }}>User (Patient)</option>
                        <option value="doctor" {{ old('role') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                    </select>
                </div>
                

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Sign Up
                </button>

                <p class="text-center mt-4">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
