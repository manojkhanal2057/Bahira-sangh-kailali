<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'bank_branch',
        'account_name',
        'account_number',
        'swift_code',
        'qr_image'
    ];
}
