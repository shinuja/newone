<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class hashmodel extends Model
{
    use HasFactory;
    protected $table="hash_tb";
    protected $fillable=['name','email','password'];
}
