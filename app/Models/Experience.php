<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'job_title',
        'company',
        'start_year',
        'end_year',
        'description',
        'sort_order',
    ];
}
