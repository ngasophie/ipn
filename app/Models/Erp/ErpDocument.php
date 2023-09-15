<?php

namespace App\Models\Erp;

use App\Support\Traits\MigrateAuthorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin Builder */
class ErpDocument extends Authenticatable
{
    const UNDELETE = 0;
    const DELETED  = 1;
    const STUDENT = 47; // Sinh viên
    const REFERRAL = 48; // Bảo lãnh giới thiệu
}
