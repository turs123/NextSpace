<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NextSpace Distributor</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-4 text-sm text-slate-900">
    @php $masuk = request('tab') === 'masuk'; @endphp
    <main class="w-full max-w-[400px] rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="text-lg font-bold text-[#1D4ED8]">NextSpace Distributor</h1>
        <nav class="my-4 flex gap-2">
            <a href="?tab=masuk" class="rounded-full px-4 py-1 {{ $masuk ? 'bg-[#1D4ED8] text-white' : '' }}">Masuk</a>
            <a href="?tab=daftar" class="rounded-full px-4 py-1 {{ $masuk ? '' : 'bg-[#1D4ED8] text-white' }}">Daftar</a>
        </nav>
        <form class="space-y-3" onsubmit="return false">
            @unless ($masuk)
                <label class="block">Nama usaha<input type="text" name="" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            @endunless
            <label class="block">Email<input type="email" name="" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            @unless ($masuk)
                <label class="block">No. HP<input type="tel" name="" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            @endunless
            <label class="block">Kata sandi<input type="password" name="" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            <button class="w-full rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">{{ $masuk ? 'Masuk' : 'Daftar sebagai distributor' }}</button>
        </form>
        @unless ($masuk)
            <p class="mt-3 text-slate-500">Akun akan diverifikasi oleh admin sebelum aktif.</p>
        @endunless
    </main>
</body>
</html>
