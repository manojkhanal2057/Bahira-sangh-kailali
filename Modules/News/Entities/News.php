<?php

namespace Modules\News\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\News\Database\factories\NewsFactory;

class News extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'title',
        'icon',
        'image',
        'video',
        'video_description',
        'short_description',
        'description',
        'status',
    ];
    
    protected static function newFactory(): NewsFactory
    {
        //return NewsFactory::new();
    }
}
