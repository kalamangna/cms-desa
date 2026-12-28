<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetRealization extends Model
{
    use Auditable;
    use SoftDeletes;

    public const SOURCE_MANUAL = 'manual';

    public const SOURCE_SISKEUDES = 'siskeudes';

    protected $fillable = [
        'budget_category_id',
        'title',
        'year',
        'budget_amount',
        'realization_amount',
        'source',
        'external_code',
        'synced_at',
    ];

    protected $casts = [
        'budget_amount' => 'float',
        'realization_amount' => 'float',
        'year' => 'integer',
        'synced_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BudgetCategory::class, 'budget_category_id');
    }

    public function getPercentageAttribute()
    {
        if ($this->budget_amount <= 0) {
            return 0;
        }

        return min(($this->realization_amount / $this->budget_amount) * 100, 100);
    }
}
