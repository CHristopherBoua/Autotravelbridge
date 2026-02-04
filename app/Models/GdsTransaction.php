<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GdsTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'gds_provider',
        'operation_type',
        'request_data',
        'response_data',
        'status',
        'error_message',
        'processed_at'
    ];

    protected $casts = [
        'request_data' => 'array',
        'response_data' => 'array',
        'processed_at' => 'datetime'
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'successful';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function getStatusBadge(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'processing' => 'En cours',
            'successful' => 'Réussi',
            'failed' => 'Échoué',
            default => 'Inconnu'
        };
    }
} 