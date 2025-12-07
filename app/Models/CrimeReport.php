<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrimeReport extends Model
{
    protected $fillable = [
        'title',
        'description',
        'location',
        'status',
        'category',
        'is_anonymous',
        'user_id',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'under_investigation' => 'Dalam Investigasi',
            'resolved' => 'Selesai',
            'closed' => 'Ditutup',
            default => 'Tidak Diketahui'
        };
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'theft' => 'Pencurian',
            'assault' => 'Penyerangan',
            'vandalism' => 'Vandalisme',
            'fraud' => 'Penipuan',
            'drug_related' => 'Terkait Narkoba',
            'other' => 'Lainnya',
            default => 'Tidak Diketahui'
        };
    }

    public function getStatusLabel(): string
    {
        return $this->getStatusLabelAttribute();
    }

    public function getCategoryLabel(): string
    {
        return $this->getCategoryLabelAttribute();
    }
}
