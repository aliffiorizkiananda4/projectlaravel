<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PawnedItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'item_name',
        'description',
        'pawn_value',
        'interest_rate',
        'pawn_date',
        'due_date',
        'status',
        'image',
    ];

    protected $casts = [
        'pawn_date' => 'date',
        'due_date' => 'date',
        'pawn_value' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
