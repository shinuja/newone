<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class joinmodel2 extends Model
{
    use HasFactory;
    protected $table='marks_tb';
    protected $fillable=['sid','maths','english'];
}
