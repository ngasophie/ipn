<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'user_id',
        'ekyc_id',
        'ekyc_status',
        'card_id',
        'place_issue_card_id',
        'date_issue_card_id',
        'gender',
        'birthday',
        'email',
        'avatar',
        'marital_status',
        'ethnic',
        'nationality',
        'degree',
        'native_country_province',
        'native_country_district',
        'native_country_sub_district',
        'resident_address_province',
        'resident_address_district',
        'resident_address_sub_district',
        'resident_address_detail',
        'current_address_province',
        'current_address_district',
        'current_address_sub_district',
        'current_address_detail',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'birthday' => 'datetime',
    ];

    public const STATUS_GENDER = [
        'male', 'female', 'other',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
