<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;
    protected $perPage = 10;
        
    protected $fillable = [
        'total_amount',
        'payment_date',
        'payment_id',
    ];
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
