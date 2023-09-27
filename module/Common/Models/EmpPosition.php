<?php

namespace Module\Common\Models;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class EmpPosition extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'emp_positions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'department',
        'department_id',
        'position_name',
        'type_salary',
        'group_id',
        'group_type',
        'status',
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
