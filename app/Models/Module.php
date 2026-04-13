<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Module extends Model
{
    use HasTranslations;

    /**
     * الحقول القابلة للتعبئة
     */
    protected $fillable = [
        'parent_id',
        'appearance',
        'type',
        'name',
        'description',
        'code',
        'icon',
        'route',
        'component',
        'settings',
        'sort_order',
        'is_active',
    ];

    /**
     * الحقول التي سيتم التعامل معها كـ JSON للترجمة
     */
    public array $translatable = [
        'name',
        'description',
    ];

    /**
     * الحقول التي يتم تحويلها تلقائياً (Casting)
     */
    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * علاقة الأبناء: لجلب المستويات الأدنى (مثلاً جلب تطبيقات موديول معين)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Module::class, 'parent_id')
            ->orderBy('sort_order');
    }

    /**
     * علاقة الأب: للرجوع للمستوى الأعلى (مثلاً معرفة الموديول التابع له التطبيق)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'parent_id');
    }

    /**
     * Scopes لتسهيل الاستعلامات
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeModulesOnly($query)
    {
        return $query->where('type', 'module');
    }
}
