<?php

namespace App\Services;

use App\Models\Farmer;

class DuplicateDetectionService
{
    // ── Check if a row is a duplicate ────────────────
    public function isDuplicate(array $row): bool
    {
        // Check by RSBSA number first (most reliable)
        if (!empty($row['rsbsa_number'])) {
            $exists = Farmer::where(
                'rsbsa_number', trim($row['rsbsa_number'])
            )->exists();

            if ($exists) return true;
        }

        // Fallback: check by full name + barangay
        if (
            !empty($row['first_name']) &&
            !empty($row['last_name'])  &&
            !empty($row['barangay_id'])
        ) {
            $exists = Farmer::where('first_name', 'like',
                                    trim($row['first_name']))
                ->where('last_name', 'like',
                                    trim($row['last_name']))
                ->where('barangay_id', $row['barangay_id'])
                ->exists();

            if ($exists) return true;
        }

        return false;
    }

    // ── Count duplicates in a batch of rows ──────────
    public function countDuplicates(array $rows): int
    {
        $count = 0;
        foreach ($rows as $row) {
            if ($this->isDuplicate($row)) {
                $count++;
            }
        }
        return $count;
    }
}