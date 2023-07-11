<?php

namespace Module\Recruitment\Models;

use App\Support\Traits\ExtendedSoftDeletes;
use Illuminate\Database\Eloquent\Model;

class CandidateTag extends Model
{
    use ExtendedSoftDeletes;

    protected $table = 'candidate_tags';

    protected $fillable = [
        'tag_id',
        'candidate_id',
        'created_by',
        'deleted_by',
        'deleted_at',
    ];
}
