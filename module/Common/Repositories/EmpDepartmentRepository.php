<?php

namespace Module\Common\Repositories;

use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;
use Module\Common\Models\EmpDepartment;

class EmpDepartmentRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    public function getModelClass()
    {
        return EmpDepartment::class;
    }
}
