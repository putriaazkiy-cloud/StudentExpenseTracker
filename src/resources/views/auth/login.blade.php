<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center" bgcolor="lightblue">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-8 rounded-xl shadow w-full max-w-sm space-y-4">
        @csrf
        <h1 class="text-2xl font-bold text-center">Student Expense Tracker</h1>
        <p class="text-center text-gray-500">Masuk ke akunmu</p>

        <div>
            <label class="block text-sm">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded p-2" required autofocus>
        </div>
        <div>
            <label class="block text-sm">Password</label>
            <input type="password" name="password" class="w-full border border-gray-300 rounded p-2" required>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember"> Ingat saya
        </label>

        @if ($errors->any())
            <p class="text-red-600 text-sm">{{ $errors->first() }}</p>
        @endif

        <button class="w-full py-2 bg-indigo-600 text-white rounded">Login</button>
        <p class="text-sm text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600">Daftar</a></p>
    </form>
</body>
</html>
