@props(['title' => null])
<section {{ $attributes->class('rounded-xl border border-slate-200 bg-white p-4') }}>
    @if ($title) <h2 class="mb-3 font-semibold">{{ $title }}</h2> @endif
    {{ $slot }}
</section>
