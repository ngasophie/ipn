<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Module\Recruitment\Models\Scopes\NotDeletedScope;

class JobConfig extends Model
{
    use SoftDeletes;

    protected $table = 'job_configs';

    protected static function booted(): void
    {
        static::addGlobalScope(new NotDeletedScope());
    }

    protected $fillable = [
        'job_id',
        'type',
        'object_type',
        'object_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public const PREPARE_DOCUMENT_TYPE  = 'prepare-document'; //Hẹn pv
    public const REQUIRED_DOCUMENT_TYPE = 'required-document'; // Hẹn nhận việc
    public const DOCUMENT_TYPE          = 'document'; // Document
}
