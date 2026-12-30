<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'status',
        'description',
        'customer',
        'output',
        'service_hour',
        'performance_standard',
        'owner_department',
        'owner_division',
        'person_in_charge',
        'interested_parties',
    ];

    public function histories(): HasMany
    {
        return $this->hasMany(ServiceHistory::class);
    }
}
