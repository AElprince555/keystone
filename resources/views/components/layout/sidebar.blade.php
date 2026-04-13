{{-- السايدبار القابل للطي --}}
<x-slot:sidebar drawer="main-drawer" collapsible collapse_text="hide" class="bg-base-100 shadow-xl flex flex-col h-screen">

    {{-- 1. القسم العلوي: اللوجو (ثابت) --}}
    <div class="pt-5 px-5">
        <x-keystone-brand title="Keystone" subtitle="ERP System" icon="o-bolt" />
    </div>

    <x-mary-menu-separator />

    {{-- 2. القسم الأوسط: القوائم (قابلة للتمرير) --}}
    {{-- نستخدم flex-1 و overflow-y-auto لجعل هذا الجزء فقط هو الذي يمرر --}}
    <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar">
        <x-mary-menu activate-by-route>
            <x-mary-menu-item title="الرئيسية" icon="o-home" link="/dashboard" />

            <x-mary-menu-sub title="الموارد البشرية" icon="o-users">
                <x-mary-menu-item title="الموظفين" icon="o-user-group" link="###" />
                <x-mary-menu-item title="الرواتب" icon="o-banknotes" link="###" />
            </x-mary-menu-sub>

            <x-mary-menu-item title="المخازن" icon="o-archive-box" link="###" />
            <x-mary-menu-item title="المبيعات" icon="o-shopping-cart" link="###" />
            <x-mary-menu-item title="التقارير" icon="o-chart-bar" link="###" />

            {{-- يمكنك إضافة روابط كثيرة هنا للتجربة وسيعمل التمرير --}}
        </x-mary-menu>
    </div>

    <x-mary-menu-separator />

    {{-- 3. القسم السفلي: التنبيهات والمستخدم (ثابت في الأسفل) --}}
    <div class="p-2 space-y-2">
        {{-- أزرار الرسائل والتنبيهات --}}
        <div class="flex items-center justify-around py-2 px-4 bg-base-200/50 rounded-2xl mx-2">
            <x-mary-button icon="o-envelope" class="btn-ghost btn-sm" tooltip="الرسائل" />
            <x-mary-button icon="o-bell" class="btn-ghost btn-sm" tooltip="التنبيهات" />
        </div>

        {{-- قائمة المستخدم (Dropdown) --}}
        <x-mary-dropdown scrollable class="w-full">
            <x-slot:trigger>
                <div class="flex items-center gap-3 p-2 hover:bg-base-200 rounded-xl cursor-pointer transition-all">
                    <x-mary-avatar image="https://picsum.photos/200" class="w-10! h-10! rounded-full border-2 border-primary" />
                    <div class="flex-1 overflow-hidden group-[.sidebar-collapsed]:hidden">
                        <p class="text-sm font-bold truncate">أحمد البرنس</p>
                        <p class="text-[10px] text-base-content/50 truncate">مدير النظام</p>
                    </div>
                </div>
            </x-slot:trigger>

            <x-mary-menu-item title="الملف الشخصي" icon="o-user" />
            <x-mary-menu-item title="الإعدادات" icon="o-cog-6-tooth" />
            <x-mary-menu-item title="اللغة (العربية)" icon="o-language" />
            <x-mary-menu-separator />
            <x-mary-menu-item title="تسجيل الخروج" icon="o-power" class="text-error" />
        </x-mary-dropdown>

    </div>

</x-slot:sidebar>
