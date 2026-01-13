<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'interest_rate',
        'is_active'
    ];

    public function pawnApplications()
    {
        return $this->hasMany(PawnApplication::class);
    }
}
