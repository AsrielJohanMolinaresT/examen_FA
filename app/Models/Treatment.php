<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;
    protected $perPage = 10;
        
    protected $fillable = [
        'name',
        'description',
        'cost',
        'specialty',
        'dentist_id',
    ];
    public function dentist()
    {
        return $this->belongsTo(Dentist::class);
    }
}
