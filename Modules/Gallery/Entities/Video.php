<?php

namespace Modules\Gallery\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['status','url','image'];

     /**
     * The attributes that should be cast.
     *
     * @var array
     */

    protected static function newFactory()
    {
        return \Modules\Gallery\Database\factories\VideoFactory::new();
    }
}
