<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterList extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'file_name',
        'file_path',
        'status',
        'total_records',
        'duplicates_found',
        'uploaded_by',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'datetime',
        ];
    }

    // Relationships
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Status Helpers
    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    public function isSynced(): bool
    {
        return $this->status === 'Synced';
    }

    public function isFailed(): bool
    {
        return $this->status === 'Failed';
    }
}