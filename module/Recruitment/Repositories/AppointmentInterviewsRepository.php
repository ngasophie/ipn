<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Module\Recruitment\Models\AppointmentInterviewer;

class AppointmentInterviewsRepository extends BaseRepository
{
    public function getModelClass()
    {
        return AppointmentInterviewer::class;
    }

    public function getByCandidateId($appointmentId)
    {
        return $this->_model
            ->where('appointment_id', $appointmentId)
            ->first();
    }
}
