<?php

namespace Module\Common\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Common\Models\Address;

class AddressRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return Address::class;
    }
}
