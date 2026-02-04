<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Agency extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'iata_number',
        'bsp_number',
        'commission_rate',
        'status',
        'api_key',
        'webhook_url',
        'payment_config',
        'gds_config'
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'payment_config' => 'array',
        'gds_config' => 'array',
        'status' => 'string'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'status', 'commission_rate'])
            ->logOnlyDirty();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getCommissionAmount(float $totalAmount): float
    {
        return ($totalAmount * $this->commission_rate) / 100;
    }
} 