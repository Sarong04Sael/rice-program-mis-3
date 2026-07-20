<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIDuplicateLog extends Model
{
    protected $table = 'ai_duplicate_logs';

    protected $fillable = [
        'farmer_id',
        'matched_farmer_id',
        'confidence',
        'reason',
        'is_duplicate',
        'resolved',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_duplicate' => 'boolean',
            'resolved'     => 'boolean',
            'resolved_at'  => 'datetime',
        ];
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function matchedFarmer()
    {
        return $this->belongsTo(Farmer::class, 'matched_farmer_id');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function confidenceColor(): string
    {
        return match ($this->confidence) {
            'high'   => 'bg-red-100 text-red-700',
            'medium' => 'bg-yellow-100 text-yellow-700',
            'low'    => 'bg-blue-100 text-blue-700',
            default  => 'bg-gray-100 text-gray-500',
        };
    }
}