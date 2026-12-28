<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetCategory extends Model
{
    use Auditable;
    use HasSlug;
    use SoftDeletes;

    protected $fillable = ['name', 'slug'];

    public function realizations()
    {
        return $this->hasMany(BudgetRealization::class);
    }
}
