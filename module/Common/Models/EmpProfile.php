<?php

namespace Module\Common\Models;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class EmpProfile extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'emp_profiles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'user_id',
        'staff_code',
        'position_job',
        'duty_id',
        'active_date',
        'disable_date',
        'trial_date',
        'contract_date',
        'join_date',
        'seniority_date',
        'resignation',
        'type_of_employee',
        'work_status',
        'is_deposit',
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
