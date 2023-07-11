<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDocument extends Model
{
    use SoftDeletes;

    protected $table    = 'user_documents';
    protected $fillable = [
        'status',
        'user_id',
        'document_id',
        'file_path',
        'request_id',
        'created_by',
        'deleted_at',
        'deleted_by',
    ];

    public const UPDATED_AT = null;

    public const DOCUMENT_CURRICULUM_VITAE                 = 1; // Sơ yếu lý lịch
    public const DOCUMENT_ID_CARD                          = 2; // Cmt/CCCD
    public const DOCUMENT_HEALTH_CERTIFICATION             = 3; // Giấy khám sức khỏe
    public const DOCUMENT_CIC_CREDIT_INFO                  = 58; // Hồ sơ Cic
    public const DOCUMENT_GUARANTEE_COMMITMENT             = 10; // Bản cam kết bảo lãnh dân sự
    public const DOCUMENT_DRIVER_LICENSE                   = 46; // Giấy phép lái xe
    public const DOCUMENT_VEHICLE_REGISTRATION_CERTIFICATE = 60; // Giấy chứng nhận đăng ký xe
    public const DOCUMENT_CRIMINAL_RECORD_APPOINTMENT      = 57; // Giấy hẹn lý lịch tư pháp
    public const DOCUMENT_DEGREE                           = 6; // Bằng cấp

    public const DOCUMENT_NOT_UPLOAD = [
        self::DOCUMENT_ID_CARD,
    ];

    public const STATUS_NEW      = 'new';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const VIDEO_EXTENSION = [
        'mp4',
        'mpg',
        'mpeg',
        'avi',
        'flv',
        'm4v',
        'rm',
        'swf',
        'vob',
        'wmv',
        'mov',
        'mkv',
        'h264',
        '3gp',
        '3g2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
