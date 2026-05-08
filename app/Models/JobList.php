<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobList extends Model
{
    protected $fillable = [
        'title',
        'startdate',
        'enddate',
        'post',
        'jr',
        'jd',
    ];
}
