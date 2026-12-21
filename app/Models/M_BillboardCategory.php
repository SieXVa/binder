<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_BillboardCategory extends Model
{
    use HasFactory;

    protected $table = 'billboard_categories';

    protected $fillable = [
        'name',
    ];
}
