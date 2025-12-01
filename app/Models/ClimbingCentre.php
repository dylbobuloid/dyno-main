<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class ClimbingCentre extends Model
{

    use HasFactory;

    protected $fillable = ['name', 'location', 'indoors'];
    protected $table = 'climbingcentres';
    
    public function climbs(): HasMany
    {
        return $this->hasMany(Climb::class);
    }
}
