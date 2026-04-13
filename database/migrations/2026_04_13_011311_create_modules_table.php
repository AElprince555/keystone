<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('modules')->cascadeOnUpdate()->restrictOnDelete();
            // المظهر البصري (كيف سيتم رسمه في السايدبار أو الواجهة)
            $table->enum('appearance', ['folder', 'application', 'mix'])->default('application');

            // النوع الهيكلي (مكانه في طبقات الـ ERP)
            $table->enum('type', ['module', 'submodule', 'application', 'sub_application']);

            // حقول النصوص المترجمة (JSON) لدعم Spatie Translatable
            $table->json('name');
            $table->json('description')->nullable();

            $table->string('code')->unique();
            $table->string('icon')->nullable();
            $table->string('route')->nullable();
            $table->string('component')->nullable(); // اسم Livewire Component

            $table->json('settings')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
