<div class="flex items-center gap-3 p-1 hover:bg-base-200 rounded-xl cursor-pointer transition-all duration-300"
     :class="collapsed ? 'justify-center' : 'justify-start px-2'">

    {{-- صورة البروفايل --}}
    <div class="shrink-0 flex items-center justify-center">
        <x-mary-avatar
            image="https://picsum.photos/200"
            class="w-10! h-10! rounded-full border-2 border-primary transition-all duration-300"
        />
    </div>

    {{-- الاسم: يختفي تماماً عند الطي --}}
    <div class="flex-1 overflow-hidden" x-show="!collapsed" x-transition.opacity>
        <p class="text-sm font-bold truncate text-base-content">أحمد البرنس</p>
        <p class="text-[10px] opacity-50 truncate text-primary">مدير النظام</p>
    </div>
</div>
