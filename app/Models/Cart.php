<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'interior_id'
    ];

    public function interior()
    {
        return $this->belongsTo(Interior::class);
    }
}