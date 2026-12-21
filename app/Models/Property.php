<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    // Database table name
    protected $table = 'properties';

    // Fields allowed for mass assignment
    protected $fillable = [
        'landlord_id',
        'property_name',
        'property_type',
        'price',
        'location',
        'bedrooms',
        'bathrooms',
        'area',
        'description',
        'status',
    ];

    // Each property belongs to one landlord
    public function landlord(): BelongsTo
    {
        return $this->belongsTo(Landlord::class);
    }
}
