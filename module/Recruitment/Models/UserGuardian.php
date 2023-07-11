<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserGuardian extends Model
{
    use SoftDeletes;

    protected $table    = 'user_guardians';

    protected $fillable = [
        'user_id',
        'relation',
        'phone',
        'fullname',
        'gender',
        'nationality',
        'ethnic',
        'personal_id',
        'birthday',
        'current_address_detail',
        'current_address_district',
        'current_address_province',
        'current_address_sub_district',
        'resident_address_detail',
        'resident_address_district',
        'resident_address_province',
        'resident_address_sub_district',
        'authentic_place',
        'grant_place',
        'grant_date',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
