<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'agency_id',
        'type',
        'funding_source',
        'description',
        'distribution_date',
        'season',
    ];

    protected function casts(): array
    {
        return [
            'distribution_date' => 'date',
        ];
    }

    // Relationships
    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}