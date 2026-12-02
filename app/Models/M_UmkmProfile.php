<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_UmkmProfile extends Model
{
    use HasFactory;

    protected $table = 'umkm_profiles';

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
        return $this->hasMany(M_InvestorInterest::class, 'umkm_id');
    }
}
