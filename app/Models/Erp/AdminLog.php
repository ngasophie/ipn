<?php
/**
 * Created by PhpStorm.
 * User: thanhnc
 * Date: 30/12/2021
 * Time: 13:56.
 */

namespace App\Models\Erp;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminLog.
 */
class AdminLog extends Model
{
    protected $connection = 'mysql_erp_log';

    protected $table = 'admin_logs';
    /**
     * @var array
     */
    protected $fillable = [
        'admin_id',
        'fromable_type',
        'fromable_id',
        'table',
        'file_info',
        'query_info',
        'data_after',
        'data_before',
        'url',
        'ip_address',
        'device_id',
        'header_info',
        'action',
        'in_year',
        'in_month',
        'created_at',
    ];

    public $timestamps = false;

    public function fromable()
    {
        return $this->morphTo();
    }
}
