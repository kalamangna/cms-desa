<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class VillageIndex extends Model
{
    use Auditable;

    public const STATUS_OPTIONS = [
        'Mandiri' => 'Mandiri',
        'Maju' => 'Maju',
        'Berkembang' => 'Berkembang',
        'Tertinggal' => 'Tertinggal',
        'Sangat Tertinggal' => 'Sangat Tertinggal',
    ];

    protected $fillable = [
        'year',
        'idm_status',
        'idm_score',
        'idm_iks',
        'idm_ike',
        'idm_ikl',
        'sdgs_score',
    ];

    protected $casts = [
        'year' => 'integer',
        'idm_score' => 'float',
        'idm_iks' => 'float',
        'idm_ike' => 'float',
        'idm_ikl' => 'float',
        'sdgs_score' => 'float',
    ];
}
