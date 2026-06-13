<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingan';

    protected $fillable = [
        'team_a',
        'team_b',
        'group_name',
        'stadium',
        'match_date',
        'match_time'
    ];
}