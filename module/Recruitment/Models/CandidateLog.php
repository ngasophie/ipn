<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateLog extends Model
{
    protected $table = 'candidate_logs';

    protected $fillable = [
        'user_id',
        'candidate_id',
        'action',
        'desc',
        'old_value',
        'new_value',
        'column',
        'created_by',
    ];

    public const UPDATED_AT                    = null;
    public const ACTION__CREATE_USER           = 'create_user';
    public const ACTION__UPDATE_USER_PHONE     = 'update_user_phone';
    public const ACTION__UPDATE_USER_DEVICE_ID = 'update_user_device';
    public const ACTION__UPDATE_USER_STATUS    = 'update_user_status';
    public const ACTION__UPDATE_USER_INFO      = 'update_user_info';
    public const ACTION__CREATE_CANDIDATE      = 'create_candidate';
    public const ACTION_ADD_NOTE               = 'add_candidate_note';
    public const ACTION_UPDATE_STATUS          = 'update_candidate_status';
    public const ACTION_REJECT                 = 'reject_candidate';
    public const ACTION_APPROVE                = 'approve_candidate';
    public const ACTION_ONBOARD                = 'onboard_candidate';

    public const ACTION_CREATE_CANDIDATE_REVIEW = 'create_candidate_review';
    public const ACTION_CREATE_NOTE_CANDIDATE   = 'create_note_candidate';

    public const ACTION_CHANGE_STATUS    = 'change_status_candidate'; // Thay đổi trạng thái ứng tuyển
    public const ACTION_EXCEPT_CANDIDATE = 'except_candidate';
    public const ACTION_ATTACH_TAG       = 'attach_tag_to_candidate'; // gan tag toi candidate
    public const ACTION_DETACH_TAG       = 'detach_tag_to_candidate'; // go tag toi candidate
}
