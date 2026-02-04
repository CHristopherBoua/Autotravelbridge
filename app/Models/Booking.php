<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Booking extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'agency_id',
        'reference',
        'customer_name',
        'customer_email',
        'customer_phone',
        'passengers',
        'flight_details',
        'total_amount',
        'commission_amount',
        'net_amount',
        'status',
        'pnr',
        'ticket_number',
        'gds_response',
        'payment_status',
        'booking_date',
        'travel_date'
    ];

    protected $casts = [
        'passengers' => 'array',
        'flight_details' => 'array',
        'total_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'gds_response' => 'array',
        'booking_date' => 'datetime',
        'travel_date' => 'datetime'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'payment_status', 'pnr', 'ticket_number'])
            ->logOnlyDirty();
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function gdsTransactions(): HasMany
    {
        return $this->hasMany(GdsTransaction::class);
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isTicketed(): bool
    {
        return !empty($this->ticket_number);
    }

    public function getStatusBadge(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'confirmed' => 'Confirmé',
            'cancelled' => 'Annulé',
            'failed' => 'Échoué',
            default => 'Inconnu'
        };
    }
} 