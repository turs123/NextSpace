@props(['items'])
<div class="grid gap-4 sm:grid-cols-2 {{ count($items) === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
    @foreach ($items as $label => $value)
        <x-card><p class="text-slate-500">{{ $label }}</p><p class="text-2xl font-bold">{{ $value }}</p></x-card>
    @endforeach
</div>
