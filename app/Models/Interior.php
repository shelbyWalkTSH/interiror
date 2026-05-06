<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interior extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'area',
        'rooms',
        'type',
        'description',
    ];
}