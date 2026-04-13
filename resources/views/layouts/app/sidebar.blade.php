<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="nord">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Keystone ERP' }}</title>
        <style>
            /* هذا الكود يجبر الحاوية الداخلية للسايدبار على توزيع العناصر بالكامل */
            .drawer-side > .mary-sidebar {
                display: flex !important;
                flex-direction: column !important;
                height: 100% !important;
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans antialiased bg-base-200/50">
        <x-mary-main full-width>

            <x-slot:sidebar
                drawer="main-drawer"
                collapsible
                collapse-key="keystone-sidebar"
                class="bg-base-100 flex flex-col h-screen shadow-2xl border-l border-base-200"
            >
                {{-- 1. اللوجو (القمة) --}}
                <div class="h-20 flex-none flex items-center justify-center border-b border-base-200">
                    <x-keystone-brand />
                </div>

                {{-- 2. قسم "الأدوات والمستخدم" (أصبح الآن في الأعلى) --}}
                <div class="flex-none p-4 space-y-4 border-b border-base-200 bg-base-50/30">

                    {{-- البروفايل --}}
                    <x-layout.profile-menu />

                    {{-- أزرار الرسائل والتنبيهات --}}
                    <div
                        class="flex items-center justify-around bg-base-200/50 p-2 rounded-2xl transition-all"
                        :class="collapsed ? 'flex-col gap-4' : 'flex-row'"
                    >
                        <x-mary-button icon="o-envelope" class="btn-ghost btn-sm" tooltip="الرسائل" />
                        <x-mary-button icon="o-bell" class="btn-ghost btn-sm" tooltip="التنبيهات" />
                    </div>
                </div>

                {{-- 3. المنيو والقوائم (تأخذ باقي المساحة) --}}
                <div class="flex-1 overflow-y-auto pt-2 custom-scrollbar">
                    <x-layout.sidebar-menu />
                </div>

                {{-- زر الـ Collapse سيظل في مكانه الافتراضي أسفل السايدبار --}}
            </x-slot:sidebar>

            {{-- المحتوى --}}
            <x-slot:content class="p-0! h-screen flex flex-col">
                <div class="flex-1 overflow-y-auto p-5 lg:p-10">
                    {{ $slot }}
                </div>
            </x-slot:content>

        </x-mary-main>

        <x-mary-toast />
    </body>
</html>
