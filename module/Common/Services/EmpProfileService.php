<?php

namespace Module\Common\Services;

use Module\Common\Repositories\EmpProfileRepository;

class EmpProfileService
{
    public function handleData($data)
    {
        $empProfileRepo = resolve(EmpProfileRepository::class);
        if (empty($data['after'])) {
            $empProfileRepo->delete($data['before']['id']);

            return true;
        }
        $data['after']['active_date']           = is_int($data['after']['active_date']) ? timestamp_utc($data['after']['active_date']) : $data['after']['active_date'];
        $data['after']['disable_date']          = is_int($data['after']['disable_date']) ? timestamp_utc($data['after']['disable_date']) : $data['after']['disable_date'];
        $data['after']['trial_date']            = is_int($data['after']['trial_date']) ? timestamp_utc($data['after']['trial_date']) : $data['after']['trial_date'];
        $data['after']['contract_date']         = is_int($data['after']['contract_date']) ? timestamp_utc($data['after']['contract_date']) : $data['after']['contract_date'];
        $data['after']['join_date']             = is_int($data['after']['join_date']) ? timestamp_utc($data['after']['join_date']) : $data['after']['join_date'];
        $data['after']['seniority_date']        = is_int($data['after']['seniority_date']) ? timestamp_utc($data['after']['seniority_date']) : $data['after']['seniority_date'];
        $data['after']['resignation']           = is_int($data['after']['resignation']) ? timestamp_ms_utc($data['after']['resignation']) : $data['after']['resignation'];
        if (empty($data['before'])) {
            $exist = $empProfileRepo->find($data['after']['id']);
            if (!$exist) {
                $empProfileRepo->create($data['after']);
            }

            return true;
        }

        $empProfileRepo->update($data['after']['id'], $data['after']);

        return true;
    }
}
