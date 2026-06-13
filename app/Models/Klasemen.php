<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klasemen extends Model
{
    protected $table = 'klasemen';

    protected $fillable = [
        'team',
        'group_name',

        'played',
        'win',
        'draw',
        'loss',

        'goals_for',
        'goals_against',
        'goal_difference',

        'points'
    ];
}