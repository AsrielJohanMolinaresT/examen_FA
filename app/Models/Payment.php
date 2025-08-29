<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
     protected $perPage = 10;
        
    protected $fillable = [
        'amount',
        'date_payment',
        'patient_id',
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function billing()
    {
        return $this->hasOne(Billing::class);
    }
}
