<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
      use HasFactory;
      protected $perPage = 10;
      
      protected $fillable = [
         'date_appoitment',
         'time',
         'dentist_id',
         'patient_id',
      ];

      public function dentist()
      {
      return $this->belongsTo(Dentist::class);
      }
         public function patient()
      {
      return $this->belongsTo(Patient::class);
      }
}

