<?php

namespace App\Models\Erp;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class ErpUserWorkType extends Authenticatable
{
    use Notifiable;
    use MigrateAuthorize;

    protected $table      = 'users_work_types';

    public const STATUS_ACTIVE     = 'active';
    public const STATUS_PENDING       = 'pending';
}
