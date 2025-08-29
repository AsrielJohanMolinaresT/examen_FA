<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dentist extends Model
    {
        use HasFactory;
        protected $perPage = 10;
        
        protected $fillable = ['name', 
        'years_old',
        'specialty',
        'phone',
        'identification_card',
        'email',
        'address',
      ];

    public function treatments()
    {
        return $this->hasMany(Treatment::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }


    }
