<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarouselImage extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'decription',
        'image'
    ];
}
