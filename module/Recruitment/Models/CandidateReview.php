<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CandidateReview extends Model
{
    use SoftDeletes;

    public const WORK_EXPERIENCE = [
        'have_experience', 'no_experience', 'leave_go_back_work',
    ];
    public const WORK_FORM = [
        'student_part_time', 'labor_part_time', 'full_time',
    ];
    public const ORIGIN = [
        'in_province', 'out_province',
    ];

    public const TYPE_CONTACT_INTERVIEW     = 'contact_interview';
    public const TYPE_CONTACT_EXPECT_JOIN   = 'contact_expect_join';
    public const TYPE_INTERVIEW_EXPECT_JOIN = 'interview_expect_join';
    public const REVIEW_TYPES               = [
        self::TYPE_CONTACT_EXPECT_JOIN, self::TYPE_CONTACT_INTERVIEW, self::TYPE_INTERVIEW_EXPECT_JOIN,
    ];

    public const STATUS_CANDIDATE_ACCEPT_REVIEW = [
        'contact', 'interview',
    ];
    protected $fillable = [
        'candidate_id',
        'work_experience',
        'work_form',
        'origin',
        'desired_salary',
        'family_circumstances',
        'overall_rating',
        'review_type',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
