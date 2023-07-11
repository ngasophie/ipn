<?php

use Module\Recruitment\Models\CandidateAppointment;

return [
    CandidateAppointment::CANDIDATE_SMS_INTERVIEW  => 'GHTK moi ban den phong van vi tri :job_name vao luc :time ngay :date tai Kho: :station. D/c: :address. Vui long chuan bi ho so bao gom: :documents. Moi thac mac lien he SDT: :phone',
    CandidateAppointment::CANDIDATE_SMS_JOIN       => 'GHTK thong bao ban da trung tuyen vi tri :job_name tai Kho: :station. D/c: :address. Vui long chuan bi ho so bao gom: :documents. Nhan viec vao luc :time ngay :date. Moi thac mac lien he: :phone',
    CandidateAppointment::CANDIDATE_SMS_DEFAULT    => 'Vui long chuan bi CMND/CCCD va So ho khau (photo cong chung).',
];
