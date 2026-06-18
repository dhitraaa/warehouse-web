@props(['title', 'value', 'icon', 'color' => 'blue'])

@php
    $colorClasses = match($color) {
        'blue' => 'from-blue-500/20 to-indigo-500/10 text-blue-400 border-blue-500/30',
        'yellow' => 'from-amber-500/20 to-orange-500/10 text-amber-400 border-amber-500/30',
        'red' => 'from-rose-500/20 to-red-500/10 text-rose-400 border-rose-500/30',
        'green' => 'from-emerald-500/20 to-teal-500/10 text-emerald-400 border-emerald-500/30',
        'purple' => 'from-violet-500/20 to-fuchsia-500/10 text-violet-400 border-violet-500/30',
        default => 'from-slate-500/20 to-slate-500/10 text-slate-400 border-slate-500/30',
    };

    $iconClasses = match($icon) {
        'box' => 'fa-box',
        'tags' => 'fa-tags',
        'exchange-alt' => 'fa-exchange-alt',
        'exclamation-triangle' => 'fa-exclamation-triangle',
        'times-circle' => 'fa-times-circle',
        default => 'fa-circle',
    };
@endphp

<div class="bg-slate-900/60 backdrop-blur-md border border-slate-800 rounded-2xl p-6 flex items-center justify-between shadow-xl transition-all duration-300 hover:scale-[1.02] hover:border-slate-700">
    <div class="space-y-2">
        <span class="text-sm font-medium text-slate-400 uppercase tracking-wider block">{{ $title }}</span>
        <h3 class="text-3xl font-extrabold text-white tracking-tight">{{ $value }}</h3>
    </div>
    <div class="p-4 rounded-xl bg-gradient-to-br border {{ $colorClasses }}">
        <i class="fas {{ $iconClasses }} text-2xl"></i>
    </div>
</div>
