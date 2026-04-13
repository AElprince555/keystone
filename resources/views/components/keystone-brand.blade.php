@props([
    'title' => 'Keystone',
    'subtitle' => 'ERP System',
    'icon' => 'o-bolt'
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-4 p-2']) }}>
    {{-- الأيقونة: تظهر دائماً --}}
    <div class="shrink-0 bg-primary/10 p-3 rounded-2xl border border-primary/20 shadow-inner">
        <x-mary-icon :name="$icon" class="w-8 h-8 text-primary" />
    </div>

    {{-- النصوص: تختفي باستخدام Alpine.js المرتبط بالسايدبار --}}
    {{-- لاحظ استخدام x-show="!collapsed" --}}
    <div class="flex flex-col" x-show="!collapsed" x-transition.opacity>
        <span class="text-3xl font-extrabold tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">
            {{ $title }}
        </span>
        <span class="text-[10px] font-medium text-base-content/60 tracking-widest uppercase -mt-1">
            {{ $subtitle }}
        </span>
    </div>
</div>
