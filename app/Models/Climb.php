<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Climb extends Model
{
    use HasFactory;

    protected $fillable = ['grade', 'style', 'notes', 'fileName'];

    public function climbingCentre(): BelongsTo
    {
        return $this->belongsTo(ClimbingCentre::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
        
    }
}
