<?php

namespace App\Services;

use App\Models\Barangay;
use App\Models\Farmer;
use App\Models\MasterList;
use App\Models\AIDuplicateLog;
use League\Csv\Reader;

class MasterListSyncService
{
    public function __construct()
    {
    }

    // ── Parse uploaded CSV file ───────────────────────
    public function parseCSV(string $filePath): array
    {
        $csv = Reader::createFromPath(
            storage_path('app/' . $filePath)
        );

        $rows = [];
        $errors = [];

        // Pre-load barangays for fast lookup
        $barangays = Barangay::pluck('id', 'name')
            ->mapWithKeys(fn($id, $name) => [
                strtolower(trim($name)) => $id
            ]);

        foreach ($csv->getRecords() as $index => $record) {
            $row = $this->mapRow(
                $record,
                $barangays,
                $errors,
                $index
            );

            if ($row) {
                $rows[] = $row;
            }
        }

        return [
            'rows'   => $rows,
            'errors' => $errors,
        ];
    }

    // ── Map CSV row to farmer fields ──────────────────
    private function mapRow(
        array $record,
        $barangays,
        array &$errors,
        int $index
    ): ?array {
        $lineNum = $index + 2; // +2 because row 1 = header

        // Required field check
        if (
            empty(trim($record['first_name'] ?? '')) ||
            empty(trim($record['last_name'] ?? ''))
        ) {
            $errors[] = "Row {$lineNum}: Missing first or last name.";
            return null;
        }

        // Resolve barangay name → ID
        $barangayName = strtolower(
            trim($record['barangay'] ?? '')
        );

        $barangayId = $barangays[$barangayName] ?? null;

        if (!$barangayId) {
            $errors[] = "Row {$lineNum}: Barangay '{$record['barangay']}' not found.";
            return null;
        }

        return [
            'rsbsa_number'   => trim($record['rsbsa_number'] ?? ''),
            'first_name'     => trim($record['first_name']),
            'middle_name'    => trim($record['middle_name'] ?? ''),
            'last_name'      => trim($record['last_name']),
            'suffix'         => trim($record['suffix'] ?? ''),
            'sex'            => ucfirst(
                strtolower(trim($record['sex'] ?? ''))
            ),
            'birthdate'      => $this->parseDate(
                $record['birthdate'] ?? null
            ),
            'contact_number' => trim(
                $record['contact_number'] ?? ''
            ),
            'barangay_id'    => $barangayId,
            'farm_location'  => trim(
                $record['farm_location'] ?? ''
            ),
            'farm_area'      => is_numeric(
                $record['farm_area'] ?? ''
            )
                ? (float) $record['farm_area']
                : null,
        ];
    }

    // Unsaon pag-parse sa date
    private function parseDate($date)
    {
        if (!$date) return null;
        try {
            return \Carbon\Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    // ── Sync parsed rows into farmers table ──────────
    public function sync(MasterList $masterList, array $rows): array
    {
        $synced     = 0;
        $duplicates = 0;
        $aiService  = app(AIDuplicateService::class);

        foreach ($rows as $row) {
            $result      = $aiService->checkDuplicate($row);
            $isDuplicate = $result['is_duplicate'];

            $farmer = Farmer::create(array_merge($row, [
                'is_duplicate' => $isDuplicate,
            ]));

            AIDuplicateLog::create([
                'farmer_id'         => $farmer->id,
                'matched_farmer_id' => $result['matched_farmer'],
                'confidence'        => $result['confidence'],
                'reason'            => $result['reason'],
                'is_duplicate'      => $isDuplicate,
            ]);

            $isDuplicate ? $duplicates++ : $synced++;
        }

        $masterList->update([
            'status'           => 'Synced',
            'total_records'    => $synced + $duplicates,
            'duplicates_found' => $duplicates,
            'synced_at'        => now(),
        ]);

        // ── Notify all users after sync using shortcut ──
        $notifService = app(FarmerNotificationService::class);
        $notifService->notifyMasterListSynced(
            $masterList,
            $synced,
            $duplicates
        );

        return [
            'synced'     => $synced,
            'duplicates' => $duplicates,
        ];
    }
}
