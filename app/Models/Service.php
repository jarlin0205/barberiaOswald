<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'duration_minutes', 'category', 'image_path', 'service_category_id', 'rating'];

    public function category_rel()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
