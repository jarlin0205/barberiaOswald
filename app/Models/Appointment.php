<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    const STATUS_SCHEDULED = 'Agendada';
    const STATUS_CONFIRMED = 'Confirmada';
    const STATUS_COMPLETED = 'Completada';
    const STATUS_CANCELLED = 'Cancelada';

    protected $fillable = [
        'client_name', 
        'client_phone', 
        'client_email', 
        'professional_id', 
        'service_id', 
        'scheduled_at', 
        'status', 
        'notes',
        'is_read'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getTimeUntilAttribute()
    {
        $now = now();
        $at = $this->scheduled_at;
        
        if ($at->isPast()) {
            return 'En curso / Pasada';
        }

        $diff = $now->diff($at);
        $days = $diff->d + ($diff->m * 30) + ($diff->y * 365); // Simplificado para días totales
        $hours = $diff->h;
        $minutes = $diff->i;

        if ($days > 0) {
            $parts = ["{$days}d"];
            if ($hours > 0) $parts[] = "{$hours}h";
            if ($minutes > 0) $parts[] = "{$minutes}m";
            return "Faltan " . implode(' ', $parts);
        }
        
        if ($hours > 0) {
            $parts = ["{$hours}h"];
            if ($minutes > 0) $parts[] = "{$minutes}m";
            return "Faltan " . implode(' ', $parts);
        }

        return "Faltan {$minutes} min";
    }

    public function sale()
    {
        return $this->hasOne(Sale::class);
    }
}
