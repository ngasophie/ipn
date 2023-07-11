<?php

use Module\Recruitment\Models\CandidateLog;

return [
    'desc' => [
        // 'action' => 'desc',
        CandidateLog::ACTION__CREATE_USER            => 'Thêm mới user thành công',
        CandidateLog::ACTION__CREATE_CANDIDATE       => 'Ứng viên ứng tuyển!',
        CandidateLog::ACTION_CREATE_CANDIDATE_REVIEW => 'GHTK Building Đánh giá ứng viên: Kinh nghiệm làm việc: :work_experience, Hình thức làm việc: :work_form, Xuất xứ: :origin, Kỳ vọng lương: :desired_salary, Hoàn cảnh gia đình: :family_circumstances, Đánh giá: :overall_rating ',
        CandidateLog::ACTION_ATTACH_TAG              => 'GHTK Building thêm tag :tag_name',
        CandidateLog::ACTION_DETACH_TAG              => 'GHTK Building xóa tag :tag_name',
        CandidateLog::ACTION_CREATE_NOTE_CANDIDATE   => 'Thêm ghi chú',
        CandidateLog::ACTION_CHANGE_STATUS           => 'Cập nhật trạng thái ứng viên',
        CandidateLog::ACTION_REJECT                  => 'Đã từ chối ứng viên, gắn thẻ: :tag_name',
        CandidateLog::ACTION_APPROVE                 => 'Đã duyệt ứng viên',
        CandidateLog::ACTION_ONBOARD                 => 'Tạo hồ sơ nhân việc cho ứng viên',
    ],
    'messages' => [
        // 'action' => 'message_format',
        'default'                                  => ':datetime :user, :desc:, :new_value',
        CandidateLog::ACTION_EXCEPT_CANDIDATE      => ':datetime :user, :new_value',
        CandidateLog::ACTION_CHANGE_STATUS         => ':datetime :user, :desc, chuyển từ :old_value sang :new_value',
        CandidateLog::ACTION_CREATE_NOTE_CANDIDATE => ':datetime :user, :desc: :new_value',
        CandidateLog::ACTION_REJECT                => ':datetime :user, :desc, lý do: :reason',
        CandidateLog::ACTION_APPROVE               => ':datetime :user, :desc, cập nhật trạng thái từ :old_value sang :new_value',
        CandidateLog::ACTION_ONBOARD               => ':datetime :user, :desc, :new_value',
    ],
    'old_value' => [
        // 'action' => 'value_format',
    ],
    'new_value' => [
        // 'action' => 'value_format',
        CandidateLog::ACTION_ONBOARD => 'ngày nhận việc: :onboard_date, profile: :master_profile_id, username: :username',
    ],
    'appointment' => [
        'type_interview_join_appointment' => ':action lúc :time ngày :date tại :station', // Hẹn phỏng vấn, nhận việc
        'type_contact_appointment'        => 'Hẹn liên hệ lúc :time ngày :date', // Liện hệ
    ],
];
