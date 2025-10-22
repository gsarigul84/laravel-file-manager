<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StartingPath extends Model
{
    //
    protected $table = 'starting_paths';

    protected $fillable = [
        'path',
        'name',
    ];
}
