<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentInterviewer extends Model
{
    protected $table = 'appointment_interviewers';

    protected $fillable = [
        'appointment_id',
        'ghtk_user_id',
        'created_by',
        'updated_by',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(CandidateAppointment::class, 'appointment_id');
    }
}
