<?php

namespace Modules\Team\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Team\Database\factories\VolunteerFormFactory;

class VolunteerForm extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'proficiency',
        'availability',
        'experience',
        'why_volunteer',
    ];

    public function roles()
    {
        return $this->hasMany(VolunteerRole::class);
    }

    protected static function newFactory()
    {
        //return VolunteerFormFactory::new();
    }
}
