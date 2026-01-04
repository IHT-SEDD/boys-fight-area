<?php

namespace App\Models\Master;

use App\Enums\MasterStatus;
use Illuminate\Database\Eloquent\Model;

class FightType extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => MasterStatus::class,
    ];

    public const Searchable = ['code', 'name', 'is_active', 'created_at', 'updated_at'];
    public const Unsearchable = ['id'];
}
