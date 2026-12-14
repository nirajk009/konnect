<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
    protected $table = 'education_master';
    protected $fillable = [

        'education_title','created_by','created_at','updated_at','updated_by'

    ];
}
