<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'abbreviation',
    ];

    // Relationships
    public function farmers()
    {
        return $this->hasMany(Farmer::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    public function masterLists()
    {
        return $this->hasMany(MasterList::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}