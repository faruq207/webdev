<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model // ✅ singular, PascalCase
{
    use HasFactory;

     protected $fillable = ['name', 'job', 'phone', 'email'];

}
