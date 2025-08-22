<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name','last_name','email','password',
        'dob','contact_number','confirmation_flag','registration_complete'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'confirmation_flag' => 'boolean',
        'registration_complete' => 'boolean',
        'dob' => 'date',
    ];

    public function tokens()
    {
        return $this->hasMany(UserToken::class);
    }

    public function wellnessInterests()
    {
        return $this->belongsToMany(WellnessInterest::class, 'user_wellness_interest');
    }

    public function wellbeingPillars()
    {
        return $this->belongsToMany(WellbeingPillar::class, 'user_wellbeing_pillar');
    }
}
