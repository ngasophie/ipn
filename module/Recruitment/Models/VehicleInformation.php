<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleInformation extends Model
{
    protected $table    = 'vehicle_information';
    protected $fillable = ['user_id', 'head_license_plate', 'tail_license_plate', 'created_by', 'updated_by'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
