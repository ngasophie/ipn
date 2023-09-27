<?php

namespace Module\Common\Services;

use Module\Common\Repositories\StationRepository;

class StationService extends BaseService
{
    public function getRepo()
    {
        return StationRepository::class;
    }
}
