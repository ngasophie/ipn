<?php

namespace Module\Common\Models;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class User extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'username',
        'fullname',
        'tel',
        'tel2',
        'validate_tel',
        'img',
        'group_id',
        'status_id',
        'station_id',
        'virtual_user',
        'created',
        'created_by',
        'modified',
        'modified_by',
        'link_avatar',
        'master_profile_id',
        'main_profile_id',
        'iam_id',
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
