<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use SoftDeletes;

    public const TYPE = [
        'personal', 'global',
    ];

    public const TAG_ID_KHONG_DEN_PHONG_VAN = 4;

    protected $table = 'tags';

    protected $fillable = [
        'name',
        'type',
        'created_by',
        'updated_by',
        'deleted_by',
        'deleted_at',
    ];
}
