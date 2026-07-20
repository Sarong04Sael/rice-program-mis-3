<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'rsbsa_number',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'sex',
        'birthdate',
        'contact_number',
        'barangay_id',
        'farm_location',
        'farm_area',
        'is_duplicate',
    ];

    protected function casts(): array
    {
        return [
            'birthdate'    => 'date',
            'is_duplicate' => 'boolean',
            'farm_area'    => 'decimal:2',
        ];
    }

    // Relationships
    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    // Full Name Helper
    public function getFullNameAttribute(): string
    {
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        $name .= ' ' . $this->last_name;
        if ($this->suffix) {
            $name .= ' ' . $this->suffix;
        }
        return $name;
    }
}