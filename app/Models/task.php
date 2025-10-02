<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class task extends Model
{
    // meaning ng fillable is pwedeng mag mass assign and kapag guarded naman ay ang kabaligatran
    protected $fillable = [
        'taskTitle',
        'task'
        ];
}
