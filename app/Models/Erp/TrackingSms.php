<?php

namespace App\Models\Erp;

use App\Support\Traits\EncryptsAttributes;
use Illuminate\Database\Eloquent\Model;

class TrackingSms extends Model
{
    use EncryptsAttributes;

    protected $connection = 'mysql_erp_log';

    protected $table = 'tracking_sms';

    /**
     * Khai bao các trường mã hóa vào DB.
     *
     * @var array
     */
    protected $encrypts = ['content'];
    /**
     * @var array
     */
    protected $fillable = [
        'user_id',
        'phone',
        'content',
        'sms_type',
        'file_info',
        'status',
        'url',
        'admin_id',
        'header_info',
        'in_year',
        'in_month',
        'created_at',
    ];

    public $timestamps = false;

    public const INCOME_TAX_TYPE = 1;
}
