<?php

namespace App\Services\ErpUserWorkType;

use App\Repositories\ErpUserWorkType\ErpUserWorkTypeRepository;

class ErpUserWorkTypeService
{
    public function handleDataUserWorkType($data)
    {
        $dateTime   = config('config.datetime_format');
        $userWtRepo = resolve(ErpUserWorkTypeRepository::class);
        if (empty($data['after'])) {
            $userWtRepo->delete($data['after']['id']);

            return true;
        }

        if (empty($data['before'])) {
            $exist = $userWtRepo->find($data['after']['id']);
            if (!$exist) {
                $userWtRepo->create($data['after']);
            }

            return true;
        }
        $data['after']['created']  = is_int($data['after']['created']) ? date($dateTime, $data['after']['created'] / 1000) : $data['after']['created'];
        $data['after']['modified'] = is_int($data['after']['modified']) ? date($dateTime, $data['after']['modified'] / 1000) : $data['after']['modified'];

        $userWtRepo->update($data['after']['id'], $data['after']);

        return true;
    }
}
