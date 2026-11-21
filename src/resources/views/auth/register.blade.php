<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <form method="POST" action="{{ route('register') }}" class="bg-white p-8 rounded-xl shadow w-full max-w-sm space-y-4">
        @csrf
        <h1 class="text-2xl font-bold text-center">Buat Akun</h1>

        <div>
            <label class="block text-sm">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-gray-300 rounded p-2" required autofocus>
        </div>
        <div>
            <label class="block text-sm">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded p-2" required>
        </div>
        <div>
            <label class="block text-sm">Password (min. 8 karakter)</label>
            <input type="password" name="password" class="w-full border border-gray-300 rounded p-2" required>
        </div>
        <div>
            <label class="block text-sm">Ulangi Password</label>
            <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        @if ($errors->any())
            <p class="text-red-600 text-sm">{{ $errors->first() }}</p>
        @endif

        <button class="w-full py-2 bg-indigo-600 text-white rounded">Daftar</button>
        <p class="text-sm text-center">Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600">Login</a></p>
    </form>
</body>
</html>
