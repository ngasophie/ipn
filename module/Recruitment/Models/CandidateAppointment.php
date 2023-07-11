<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateAppointment extends Model
{
    protected $fillable = [
        'candidate_id',
        'type',
        'station_id',
        'appointment_time',
        'created_by',
        'updated_by',
    ];

    public const CONTACT_TYPE            = 'expected_contact';
    public const EXPECTED_INTERVIEW_TYPE = 'expected_interview';
    public const EXPECTED_JOIN_TYPE      = 'expected_join';

    public static function getTypeName($type)
    {
        return match ($type) {
            self::CONTACT_TYPE            => 'Hẹn liên hệ',
            self::EXPECTED_INTERVIEW_TYPE => 'Hẹn phỏng vấn',
            self::EXPECTED_JOIN_TYPE      => 'Hẹn nhận việc',
        };
    }

    public function interviewers(): HasMany
    {
        return $this->hasMany(AppointmentInterviewer::class, 'appointment_id');
    }

    public const CANDIDATE_SMS_INTERVIEW = 'candidate_sms_interview';
    public const CANDIDATE_SMS_JOIN      = 'candidate_sms_join';
    public const CANDIDATE_SMS_DEFAULT   = 'candidate_sms_default';

    public const CANDIDATE_MESSAGE_INTERVIEW = 'candidate_message_interview';
    public const CANDIDATE_MESSAGE_JOIN      = 'candidate_message_join';
    public const CANDIDATE_MESSAGE_CONTACT   = 'candidate_message_contact';
}
