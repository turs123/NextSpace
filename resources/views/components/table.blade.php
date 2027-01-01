@props(['head'])
<div class="overflow-x-auto">
    <table class="w-full text-left whitespace-nowrap [&_td]:border-t [&_td]:border-slate-100 [&_td]:px-2 [&_td]:py-2.5 [&_th]:px-2 [&_th]:py-2 [&_th]:font-medium [&_th]:text-slate-500">
        <thead><tr>@foreach ($head as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
