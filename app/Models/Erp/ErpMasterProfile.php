<?php

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** @mixin Builder */
class ErpMasterProfile extends Authenticatable
{
    const DISABLE_STATUS = 'disable';
    const ACTIVE_STATUS = 'active';
    const PAUSE_STATUS = 'pause';
    const NOT_VERIFIED_STATUS = 'not_verified';
}
