<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - NextSpace Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-4 font-['Inter',sans-serif] text-slate-900">
    <main class="w-full max-w-[400px] rounded-xl border border-slate-200 bg-white p-8">
        <p class="text-lg font-bold text-[#1D4ED8]">NextSpace Admin</p>
        <h1 class="mt-3 text-xl font-bold">Masuk</h1>

        <form method="POST" action="{{ url('/admin/login') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm focus:border-[#1D4ED8] focus:outline-2 focus:outline-[#1D4ED8]">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                       class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm focus:border-[#1D4ED8] focus:outline-2 focus:outline-[#1D4ED8]">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="h-10 w-full cursor-pointer rounded-md bg-[#1D4ED8] text-sm font-medium text-white hover:bg-[#1E40AF]">
                Masuk
            </button>
        </form>

        <a href="#" class="mt-4 inline-block text-sm font-medium text-[#1D4ED8] hover:underline">Lupa kata sandi?</a>
    </main>
</body>
</html>
