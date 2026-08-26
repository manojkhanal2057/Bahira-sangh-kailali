<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'banks';

    protected $fillable = [
        'bank_name',
        'bank_branch',
        'account_name',
        'account_number',
        'swift_code',
        'qr_image',
    ];
}
