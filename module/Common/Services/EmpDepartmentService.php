<?php

namespace Module\Common\Services;

use Module\Common\Repositories\EmpDepartmentRepository;

class EmpDepartmentService extends BaseService
{
    public function getRepo()
    {
        return EmpDepartmentRepository::class;
    }
}
