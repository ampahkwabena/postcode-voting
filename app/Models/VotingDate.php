<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VotingDate extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'start_date',
        'end_date'
    ];
}
