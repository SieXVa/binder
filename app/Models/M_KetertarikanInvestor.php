<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_KetertarikanInvestor extends Model
{
    use HasFactory;

    protected $table = 'ketertarikan_investor';

    protected $fillable = [
        'investor_id',
        'umkm_id',
        'message',
        'status',
        'start_date',
        'end_date',
        'cooperation_type',
        'funding_amount',
        'signature_path',
        'document_number',
        'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'funding_amount' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function investor()
    {
        return $this->belongsTo(M_User::class, 'investor_id');
    }

    public function umkm()
    {
        return $this->belongsTo(M_ProfilUmkm::class, 'umkm_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'on_progress' => 'On Progress',
            'completed' => 'Completed',
            'rejected' => 'Rejected',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-warning text-dark',
            'on_progress' => 'bg-info text-dark',
            'completed' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getCooperationTypeLabelAttribute(): string
    {
        return match ($this->cooperation_type) {
            'promosi' => 'Promosi',
            'pemberian_dana' => 'Pemberian Dana',
            default => '-',
        };
    }

    public function getSignatureUrlAttribute(): ?string
    {
        if (!$this->signature_path) {
            return null;
        }

        return asset('storage/' . $this->signature_path);
    }
}
