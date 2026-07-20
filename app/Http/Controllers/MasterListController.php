<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\MasterList;
use App\Services\MasterListSyncService;
use Illuminate\Http\Request;

class MasterListController extends Controller
{
    public function __construct(
        protected MasterListSyncService $syncService
    ) {}

    // ── List all master lists ────────────────────────
    public function index()
    {
        $masterLists = MasterList::with('agency', 'uploader')
            ->latest()
            ->paginate(10);

        return view('master-lists.index',
            compact('masterLists'));
    }

    // ── Show upload form ─────────────────────────────
    public function create()
    {
        $agencies = Agency::orderBy('name')->get();
        return view('master-lists.upload', compact('agencies'));
    }

    // ── Handle CSV upload ────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'agency_id' => ['required', 'exists:agencies,id'],
            'csv_file'  => ['required', 'file', 'mimes:csv,txt',
                            'max:5120'], // 5MB max
        ]);

        // Store uploaded file
        $file     = $request->file('csv_file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('master-lists');

        // Create master list record
        $masterList = MasterList::create([
            'agency_id'    => $request->agency_id,
            'file_name'    => $fileName,
            'file_path'    => $filePath,
            'status'       => 'Pending',
            'uploaded_by'  => auth()->id(),
        ]);

        // Parse CSV
        $result = $this->syncService->parseCSV($filePath);

        if (!empty($result['errors']) && empty($result['rows'])) {
            // All rows failed parsing
            $masterList->update(['status' => 'Failed']);

            return redirect()
                ->route('master-lists.show', $masterList)
                ->with('error',
                    'CSV parsing failed. Check file format.');
        }

        // Sync valid rows
        $syncResult = $this->syncService->sync(
            $masterList,
            $result['rows']
        );

        $message = "Sync complete: "
                 . "{$syncResult['synced']} synced, "
                 . "{$syncResult['duplicates']} duplicates flagged.";

        return redirect()
            ->route('master-lists.show', $masterList)
            ->with('success', $message);
    }

    // ── Show master list details ──────────────────────
    public function show(MasterList $masterList)
    {
        $masterList->load('agency', 'uploader');
        return view('master-lists.show',
            compact('masterList'));
    }

    // ── Delete master list record (not the farmers) ──
    public function destroy(MasterList $masterList)
    {
        // Delete the stored file
        if (\Storage::exists($masterList->file_path)) {
            \Storage::delete($masterList->file_path);
        }

        $masterList->delete();

        return redirect()
            ->route('master-lists.index')
            ->with('success', 'Master list record removed.');
    }
    // ── Download sample CSV template ─────────────────
    public function sampleCSV()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sample_masterlist.csv"',
        ];

        $rows = [
            [
                'rsbsa_number', 'first_name', 'middle_name',
                'last_name', 'suffix', 'sex', 'birthdate',
                'contact_number', 'barangay', 'farm_location',
                'farm_area',
            ],
            [
                '07-0001-000001', 'Jerald', 'loremia', 'Dologuin','',
                 'Male', '2003-06-15', '09123456789',
                'El Salvador', 'Ma Asin', '1.50',
            ],
            [
                '07-0001-000002', 'Aiza', 'Arig', 'Sarong',
                '', 'Female', '2006-03-22', '09987654321',
                'Bicao', 'Upper Cabus', '0.75',
            ],
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}