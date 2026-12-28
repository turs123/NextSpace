<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - NextSpace Distributor</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#F8FAFC] font-['Inter',sans-serif] text-sm text-slate-900 md:flex">
    <aside class="border-b border-slate-200 bg-white p-4 md:w-56 md:shrink-0 md:border-r md:border-b-0">
        <p class="mb-6 px-3 text-lg font-bold text-[#1D4ED8]">NextSpace Distributor</p>
        <nav class="flex flex-wrap gap-1 md:flex-col">
            @foreach (['dashboard' => 'Dashboard', 'katalog' => 'Katalog', 'keranjang' => 'Keranjang', 'pesanan' => 'Pesanan', 'tagihan' => 'Tagihan', 'profil' => 'Profil'] as $slug => $label)
                <a href="{{ $slug === 'profil' ? '#' : url("distributor/$slug") }}" class="rounded-md px-3 py-2 {{ request()->is("distributor/$slug*") ? 'bg-blue-50 font-semibold text-[#1D4ED8]' : 'text-slate-600 hover:bg-slate-100' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="flex flex-wrap items-center gap-3 border-b border-slate-200 bg-white px-6 py-3">
            <h1 class="mr-auto text-xl font-bold">@yield('title')</h1>
            <input type="search" placeholder="Cari..." aria-label="Cari" class="h-9 w-48 rounded-md border border-slate-300 px-3">
            @yield('actions')
            <span class="flex size-9 items-center justify-center rounded-full bg-blue-100 font-semibold text-[#1D4ED8]">DS</span>
        </header>
        <main class="space-y-4 p-6">@yield('content')</main>
    </div>
</body>
</html>
