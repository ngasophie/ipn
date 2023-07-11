<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Module\Recruitment\Supports\Enums\CandidateStatus;

class Candidate extends Model
{
    protected $table = 'candidates';

    protected $fillable = [
        'user_id',
        'name',
        'job_id',
        'district_register_id',
        'province_register_id',
        'source',
        'channel',
        'status',
        'work_shift',
        'work_type',
        'expected_join_time',
        'device_android',
        'more_info',
        'ekyc_id',
        'gchat_channel_id',
        'master_profile_id',
        'apply_date',
        'reject_reason',
        'created_by',
        'updated_by',
    ];

    public const STATUS_CONTACT               = CandidateStatus::CONTACT;
    public const STATUS_CONTACT_FAIL          = CandidateStatus::CONTACT_FAIL;
    public const STATUS_CANCEL_RECRUIT        = CandidateStatus::CANCEL_RECRUIT;
    public const STATUS_RECEIVED              = CandidateStatus::RECEIVED;
    public const INTERVIEW                    = CandidateStatus::INTERVIEW;
    public const STATUS_SAVE_INFO             = CandidateStatus::SAVE_INFO;
    public const STATUS_EXPECT_JOIN           = CandidateStatus::EXPECT_JOIN;
    public const STATUS_TAKE_JOB              = CandidateStatus::TAKE_JOB;
    public const STATUS_REJECTED              = CandidateStatus::REJECTED;
    public const STATUS_REFUSED               = CandidateStatus::REFUSED;
    public const STATUS_SOCIAL_NETWORK        = 'social_network';
    public const WORK_TYPE_FULLTIME           = 'fulltime';
    public const WORK_TYPE_PART_TIME          = 'part_time';

    public const STATUS_WEB             = 'web';
    public const STATUS_EMPLOYEE        = 'employee';

    public const WORK_SHIFT_WITH_WORK_TYPE_PART_TIME = [
        'morning', 'afternoon', 'befornight', 'sunday',
    ];

    public const WORK_SHIFT_WITH_REMAINING_WORK_TYPE = [
        'day', 'night', 'all',
    ];

    public const WORK_TYPE_WITH_REMAINING_JOB = [
        'fulltime', 'part_time',
    ];

    public const WORK_TYPE_WITH_JOB_TRUCK_DRIVER = [
        'provincial', 'inter_municipal', 'long_road',
    ];

    public const STATUS_EXPECT_JOIN_TIME = [
        'after_interview', 'in_week', 'next_week', 'unknown',
    ];

    public const STATUS_SOURCE_RECRUITMENT = [
        'social_network', 'web', 'workfes', 'employee', 'outdoor', 'other',
    ];

    public const STATUS_CHANNEL_RECRUITMENT_WITH_SOURCE_WEB = [
        'ybox', 'vieclam24h', 'timviecnhanh', 'jobsgo', 'topcv', 'career_builder', 'cho_tot', 'career_link', 'other', 'ghtk.co',
    ];

    public const STATUS_CHANNEL_RECRUITMENT_WITH_SOURCE_SOCIAL_NETWORK = [
        'facebook_ads', 'nationwide_fanpage', 'provincial_fanpage', 'personal_facebook', 'zalo', 'tiktok',
    ];

    public const STATUS_REASON_LEAVE = [
        'environment_change', 'change_work_location', 'new_orientation', 'salary_benefits', 'not_suitable_management', 'other',
    ];

    public const STATUS_REASON_CHOOSING_GHTK = [
        'culture_working_environment', 'working_place', 'promotion_opportunities', 'salary_benefits', 'introduced', 'other',
    ];

    public const STATUS_STICK_WITH_GHTK = [
        'less_than_one_year', 'one_to_three_years', 'castle',
    ];

    public const SOURCE_APP_GHTK_CO  = 'ghtk.co';
    public const CHANNEL_APP_GHTK_CO = 'ghtk.co';

    public const LIST_ACTIVE_STATUSES = [
        self::STATUS_CONTACT,
        self::STATUS_CONTACT_FAIL,
        self::STATUS_RECEIVED,
        self::INTERVIEW,
        self::STATUS_SAVE_INFO,
        self::STATUS_EXPECT_JOIN,
        self::STATUS_TAKE_JOB,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function jobConfigs(): HasMany
    {
        return $this->hasMany(JobConfig::class, 'job_id', 'job_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(CandidateAppointment::class, 'candidate_id');
    }

    public function tagsId(): HasMany
    {
        return $this->hasMany(CandidateTag::class, 'candidate_id');
    }

    public function tags(): HasManyThrough
    {
        return $this->hasManyThrough(Tag::class, CandidateTag::class, 'candidate_id', 'id', 'id', 'tag_id');
    }

    public function onboardTasks(): HasMany
    {
        return $this->hasMany(CandidateOnboardTask::class, 'candidate_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CandidateLog::class, 'candidate_id');
    }
}
