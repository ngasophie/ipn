<?php

namespace App\Support\Traits;

use App\Support\Constants\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/** @mixin SoftDeletes&Model */
trait ExtendedSoftDeletes
{
    use SoftDeletes {
        SoftDeletes::runSoftDelete as parentRunSoftDelete;
    }

    /**
     * Get the name of the "deleted by" column.
     *
     * @return string
     */
    public function getDeletedByColumn()
    {
        return defined(static::class.'::DELETED_BY') ? static::DELETED_BY : 'deleted_by';
    }

    /**
     * Perform the actual delete query on this model instance.
     *
     * @return void
     */
    protected function runSoftDelete()
    {
        $this->{$this->getDeletedByColumn()} = Auth::user()?->getAuthIdentifier() ?? User::SYSTEM_ADMIN_ID;

        $this->parentRunSoftDelete();
    }
}
