<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_ProfilUmkm extends Model
{
    use HasFactory;

    protected $table = 'profil_umkm';

    protected $fillable = [
        'user_id',
        'umkm_name',
        'category',
        'location',
        'description',
        'image_path',
        'contact_info',
        'status',
    ];

    public function owner()
    {
        return $this->belongsTo(M_User::class, 'user_id');
    }

    public function interests()
    {
        return $this->hasMany(M_KetertarikanInvestor::class, 'umkm_id');
    }
}
