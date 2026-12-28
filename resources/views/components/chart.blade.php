@props(['values'])
<div class="flex h-40 items-end gap-2">
    @foreach ($values as $v)<div class="flex-1 rounded-t bg-blue-400" style="height: {{ $v }}%"></div>@endforeach
</div>
