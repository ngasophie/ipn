<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDriverLicense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'number',
        'class',
        'license_date',
        'expiry_date',
        'created_by',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];
}
