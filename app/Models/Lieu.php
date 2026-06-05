<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lieu extends Model
{
        protected $fillable = [
        'user_id',
        'nom',
        'description',
        'latitude',
        'longitude',
        'adresse'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
