{{-- 2. المنيو --}}
<div class="flex-1 overflow-y-auto pt-6 custom-scrollbar">
    <x-mary-menu activate-by-route>

        {{-- عنوان القسم: يختفي عند الطي --}}
        <div x-show="!collapsed" class="menu-title text-[10px] opacity-50 px-6 py-2 uppercase tracking-widest">
            الرئيسية
        </div>
        <x-mary-menu-item title="لوحة التحكم" icon="o-home" link="/dashboard" />

        <div x-show="!collapsed" class="menu-title text-[10px] opacity-50 px-6 py-2 uppercase tracking-widest">
            العمليات
        </div>

        <x-mary-menu-sub title="الموارد البشرية" icon="o-users">
            <x-mary-menu-item title="الموظفين" icon="o-user-group" link="###" />
        </x-mary-menu-sub>

    </x-mary-menu>
</div>
