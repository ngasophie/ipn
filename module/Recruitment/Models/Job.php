<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'jobs';

    public const STATUS_ACTIVE  = 'active';
    public const STATUS_DISABLE = 'disable';

    public const JOB_TRUCK_DRIVER = 'Tài xế xe tải';

    protected $fillable = [
        'name',
        'short_desc',
        'description',
        'status',
        'created_by',
    ];
}
