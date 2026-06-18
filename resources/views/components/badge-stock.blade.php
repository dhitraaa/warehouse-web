@props(['quantity', 'minimum'])

@php
    $status = 'normal';
    if ($quantity <= 0) {
        $status = 'empty';
    } elseif ($quantity <= $minimum) {
        $status = 'low';
    }

    $badgeClasses = match($status) {
        'empty' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
        'low' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
        'normal' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
    };

    $statusText = match($status) {
        'empty' => 'Habis (0)',
        'low' => 'Rendah (≤ ' . $minimum . ')',
        'normal' => 'Normal',
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClasses }}">
    <span class="w-1.5 h-1.5 rounded-full {{ match($status) {
        'empty' => 'bg-rose-500 animate-pulse',
        'low' => 'bg-amber-500 animate-pulse',
        'normal' => 'bg-emerald-500',
    } }}"></span>
    {{ $statusText }}
</span>
