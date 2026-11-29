@props(['label', 'value', 'note' => ''])
<div class="bg-white rounded-2xl p-4 shadow-sm">
    <p class="text-xs text-gray-400">{{ $label }}</p>
    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $value }}</p>
    <p class="text-[11px] text-brand mt-1">{{ $note }}</p>
</div>
