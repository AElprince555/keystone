<?php

namespace Database\Seeders\General\System;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => ['ar' => 'الموارد البشرية', 'en' => 'Human Resources'],
                'description' => ['ar' => 'إدارة الموظفين والرواتب', 'en' => 'Employees and Payroll'],
                'code' => 'HR', // مقطع واحد
                'icon' => 'o-users',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 1,
            ],
            [
                'name' => ['ar' => 'المالية', 'en' => 'Finance'],
                'description' => ['ar' => 'إدارة الحسابات والقيود', 'en' => 'General Ledger and Accounting'],
                'code' => 'FIN', // مقطع واحد
                'icon' => 'o-banknotes',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 2,
            ],
            [
                'name' => ['ar' => 'المخازن', 'en' => 'Inventory'],
                'description' => ['ar' => 'إدارة الأصناف والمستودعات', 'en' => 'Items and Warehouse Management'],
                'code' => 'INV', // مقطع واحد
                'icon' => 'o-archive-box',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 3,
            ],
            [
                'name' => ['ar' => 'المشاريع', 'en' => 'Projects'],
                'description' => ['ar' => 'إدارة العمليات والمشاريع', 'en' => 'Project Management'],
                'code' => 'PRJ', // مقطع واحد
                'icon' => 'o-briefcase',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 4,
            ],
            [
                'name' => ['ar' => 'المشتريات', 'en' => 'Purchasing'],
                'description' => ['ar' => 'إدارة الموردين وطلبات الشراء', 'en' => 'Procurement and Suppliers'],
                'code' => 'PUR', // مقطع واحد
                'icon' => 'o-shopping-cart',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 5,
            ],
            [
                'name' => ['ar' => 'المبيعات', 'en' => 'Sales'],
                'description' => ['ar' => 'إدارة العملاء وفواتير البيع', 'en' => 'CRM and Sales Invoices'],
                'code' => 'SAL', // مقطع واحد
                'icon' => 'o-presentation-chart-line',
                'type' => 'module',
                'appearance' => 'folder',
                'sort_order' => 6,
            ],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(
                ['code' => $module['code']],
                $module
            );
        }
    }
}
