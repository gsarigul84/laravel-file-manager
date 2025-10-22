<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileHistory extends Model
{
    //

    protected $table = 'file_history';

    protected $fillable = [
        'file_name',
        'path',
        'type',
        'file_exists',
    ];
}
