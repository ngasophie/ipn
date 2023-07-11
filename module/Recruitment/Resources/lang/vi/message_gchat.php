<?php

use Module\Recruitment\Models\CandidateAppointment;

return [
    CandidateAppointment::CANDIDATE_MESSAGE_CONTACT   => 'Cảm ơn bạn đã ứng tuyển tại GHTK. Bộ phận Nhân sự sẽ liên hệ bạn lúc :time ngày :date',
    CandidateAppointment::CANDIDATE_MESSAGE_INTERVIEW => 'GHTK mời bạn đến phỏng vấn vị trí :job_name vào lúc :time ngày :date tại Kho: :station. Đ/c: :address. Vui lòng chuẩn bị hồ sơ bao gồm: :documents. Mọi thắc mắc liên hệ SĐT: :phone.',
    CandidateAppointment::CANDIDATE_MESSAGE_JOIN      => 'GHTK thông báo bạn trúng tuyển vị trí :job_name tại Kho: :station. Đ/c: :address. Vui lòng chuẩn bị hồ sơ bao gồm: :documents. Nhận việc vào lúc :time ngày :date. Mọi thắc mắc liên hệ SĐT: :phone',
];
