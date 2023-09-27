<?php

namespace Module\Common\Services;

use Module\Common\Repositories\MasterProfileRepository;

class MasterProfileService
{
    public function handleData($data)
    {
        $masterProfileRepo = resolve(MasterProfileRepository::class);
        if (empty($data['after'])) {
            $masterProfileRepo->delete($data['before']['id']);

            return true;
        }
        $data['after']['join_date']              = is_int($data['after']['join_date']) ? timestamp_utc($data['after']['join_date']) : $data['after']['join_date'];
        $data['after']['trial_date']             = is_int($data['after']['trial_date']) ? timestamp_utc($data['after']['trial_date']) : $data['after']['trial_date'];
        $data['after']['contract_date']          = is_int($data['after']['contract_date']) ? timestamp_utc($data['after']['contract_date']) : $data['after']['contract_date'];
        $data['after']['resign_date']            = is_int($data['after']['resign_date']) ? timestamp_utc($data['after']['resign_date']) : $data['after']['resign_date'];
        $data['after']['comeback_date']          = is_int($data['after']['comeback_date']) ? timestamp_utc($data['after']['comeback_date']) : $data['after']['comeback_date'];
        $data['after']['seniority_date']         = is_int($data['after']['seniority_date']) ? timestamp_utc($data['after']['seniority_date']) : $data['after']['seniority_date'];
        $data['after']['created']                = is_int($data['after']['created']) ? timestamp_ms_utc($data['after']['created']) : $data['after']['created'];
        $data['after']['modified']               = is_int($data['after']['modified']) ? timestamp_ms_utc($data['after']['modified']) : $data['after']['modified'];

        if (empty($data['before'])) {
            $exist = $masterProfileRepo->find($data['after']['id']);
            if (!$exist) {
                $masterProfileRepo->create($data['after']);
            }

            return true;
        }

        $masterProfileRepo->update($data['after']['id'], $data['after']);

        return true;
    }
}
