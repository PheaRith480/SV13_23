<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeModel extends Model
{
    protected $table = 'employeetbl';
    protected $primaryKey = 'empid';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'employeename',
        'code',
        'gender',
        'positionid'
    ];
}
