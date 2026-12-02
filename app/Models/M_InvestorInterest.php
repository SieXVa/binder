<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_InvestorInterest extends Model
{
    use HasFactory;

    protected $table = 'investor_interests';

    protected $fillable = [
        'investor_id',
        'umkm_id',
        'message',
        'status',
    ];

    public function investor()
    {
        return $this->belongsTo(M_User::class, 'investor_id');
    }

    public function umkm()
    {
        return $this->belongsTo(M_UmkmProfile::class, 'umkm_id');
    }
}
