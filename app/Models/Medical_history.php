<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medical_history extends Model
{
    use HasFactory;
    protected $perPage = 10;
      
    protected $fillable = [
        'date',
        'description',
        'diagnosis',
        'medication',
        'notes',
        'patient_id',
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
