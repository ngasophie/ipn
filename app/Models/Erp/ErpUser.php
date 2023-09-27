<?php

namespace App\Models\Erp;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class ErpUser extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'users';

    public const STATUS_ACTIVE     = 3;
    public const STATUS_LOCK       = 2;
    public const STATUS_DEACTIVATE = 1;

    public const STATUS_LIST = [
        self::STATUS_ACTIVE           => 'Đang hoạt động',
        self::STATUS_LOCK             => 'Khóa tạm thời',
        self::STATUS_DEACTIVATE       => 'Vô hiệu hoá',
    ];

    public const SYSTEM_ADMIN = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'username',
        'fullname',
        'group_id',
        'status_id',
        'virtual_user',
        'station_id',
        'module_id',
        'master_profile_id',
        'main_profile_id',
        'iam_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'ecom_password',
        'remember_token',
        'tel',
        'tel2',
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
