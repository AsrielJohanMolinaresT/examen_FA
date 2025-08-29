<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $perPage = 10;
    
     protected $fillable = [
     'name',
     'years_old',
     'date_birth',
     'gender',
     'address',
     'phone',
     'identification_card',
     'email',
];

public function payments()
{
    return $this->hasMany(Payment::class);
}
public function medical_histories()
{
    return $this->hasMany(Medical_history::class);
}

}
