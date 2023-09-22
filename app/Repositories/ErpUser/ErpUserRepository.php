<?php

namespace App\Repositories\ErpUser;

use App\Models\Erp\ErpUser;
use App\Repositories\Base\BaseRepository;
use App\Support\Traits\BasicFetchQueriesTrait;

class ErpUserRepository extends BaseRepository
{
    use BasicFetchQueriesTrait;

    protected $user;

    public function getModelClass()
    {
        return ErpUser::class;
    }
    /**
     * @param mixed $username
     *
     * @return null|ErpUser
     */
    public function findByUsername($username, array $columns = ['*'])
    {
        return $this->_model->findBy('username', $username, $columns);
    }
}
