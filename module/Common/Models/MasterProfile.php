<?php

namespace Module\Common\Models;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class MasterProfile extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'master_profiles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'fullname',
        'staff_code',
        'join_date',
        'trial_date',
        'contract_date',
        'resign_date',
        'resign_type',
        'comeback_date',
        'seniority_date',
        'status',
        'is_virtual',
        'tel',
        'tel2',
        'validate_tel',
        'gender',
        'image_profile',
        'margin_deposit',
        'created',
        'created_by',
        'modified',
        'modified_by',
    ];

    /**
     * The name of the "created at" column.
     *
     * @var string
     */
    public const CREATED_AT = 'created';

    /**
     * The name of the "updated at" column.
     *
     * @var string
     */
    public const UPDATED_AT = 'modified';
}
