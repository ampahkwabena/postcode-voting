<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Polling extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'username',
        'email',
        'avatar',
        'login_type',
        'postcode',
        'municipality',
        'formatted_address',
        'state',
        'county',
        'hckey',
        'city',
        'country',
        'lat',
        'lng',
    ];
}
