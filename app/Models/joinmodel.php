<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class joinmodel extends Model
{
     use HasFactory;
    protected $table='students_tb';
    protected $fillable=['name','age','place'];
}
