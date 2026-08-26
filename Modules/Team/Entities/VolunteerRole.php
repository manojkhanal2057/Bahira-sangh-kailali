<?php

namespace Modules\Team\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Team\Database\factories\VolunteerRoleFactory;

class VolunteerRole extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['volunteer_form_id', 'role'];

    public function form()
    {
        return $this->belongsTo(VolunteerForm::class, 'volunteer_form_id');
    }

    protected static function newFactory()
    {
        //return VolunteerRoleFactory::new();
    }
}
