<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'service_type_id',
        'status_id',
        'service_team_id',
        'latitude',
        'longitude',
        'address',
        'description',
        'scheduled_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function serviceTeam()
    {
        return $this->belongsTo(ServiceTeam::class);
    }
}
