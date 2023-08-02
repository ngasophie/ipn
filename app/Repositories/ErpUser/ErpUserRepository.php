<?php

namespace App\Repositories\ErpUser;

use App\Models\Erp\ErpUser;
use App\Support\Traits\BasicFetchQueriesTrait;

class ErpUserRepository
{
    use BasicFetchQueriesTrait;

    protected $user;

    public function __construct(ErpUser $user)
    {
        $this->user  = $user;
        $this->model = &$this->user;
    }

    /**
     * @param mixed $username
     *
     * @return null|ErpUser
     */
    public function findByUsername($username, array $columns = ['*'])
    {
        return $this->findBy('username', $username, $columns);
    }
}
