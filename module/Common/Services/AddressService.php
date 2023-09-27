<?php

namespace Module\Common\Services;

use Module\Common\Repositories\AddressRepository;

class AddressService extends BaseService
{
    public function getRepo()
    {
        return AddressRepository::class;
    }
}
