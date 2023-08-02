<?php

namespace App\Contracts;

use App\Models\Erp\ErpUser;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

interface ErpUserService
{
    /**
     * @throws ModelNotFoundException<ErpUser>
     *
     * @return null|ErpUser
     */
    public function findOneById(int $id, array $columns = ['*'], bool $throw = false);

    /**
     * @return Collection<ErpUser>
     */
    public function getErpUserByIds(array $ids, array $columns = ['*']);
}
