<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class filemodel extends Model
{
    use HasFactory;
    protected $table='file_tb';
    protected $fillable=['name','image'];
}
