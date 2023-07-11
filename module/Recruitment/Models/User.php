<?php

namespace Module\Recruitment\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Module\Recruitment\Supports\Enums\UserStatus;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $table = 'users';

    public const STATUS_ACTIVE  = UserStatus::ACTIVE;
    public const STATUS_DISABLE = UserStatus::DISABLE;

    public const USER_ID_FOR_CANDIDATE_UPDATE_OR_CREATE = 0;

    public const DEVICE_ID_CREATED_BY_HR = '0';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'phone',
        'device_id',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'remember_token',
    ];

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'user_id');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    public function guardian(): HasOne
    {
        return $this->hasOne(UserGuardian::class, 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(UserDocument::class, 'user_id');
    }

    public function driverLicense(): HasOne
    {
        return $this->hasOne(UserDriverLicense::class, 'user_id');
    }

    public function vehicleInfo(): HasOne
    {
        return $this->hasOne(VehicleInformation::class, 'user_id');
    }
}
