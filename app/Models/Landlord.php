<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Landlord extends Model
{
    // Database table name
    protected $table = 'landlords';

    // Fields allowed for mass assignment
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    // One landlord can have many properties
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
