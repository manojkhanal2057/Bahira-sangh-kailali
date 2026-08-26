<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grievance extends Model
{
    use HasFactory;
    protected $fillable = [
        'organization_name', 'full_name', 'gender', 'age',
        'contact_number', 'address', 'relationship',
        'grievance_type', 'description', 'incident_date',
        'incident_time', 'incident_place', 'reported_before',
        'desired_resolution'
    ];

    protected $casts = [
        'grievance_type' => 'array',
    ];
}
