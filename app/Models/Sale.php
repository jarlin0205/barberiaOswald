<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'appointment_id', 
        'professional_id', 
        'total', 
        'payment_method', 
        'cash_amount', 
        'account_amount', 
        'status'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
