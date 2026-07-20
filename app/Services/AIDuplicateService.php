<?php

namespace App\Services;

use App\Models\Farmer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIDuplicateService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://api.anthropic.com/v1/messages';
    protected string $model  = 'claude-sonnet-4-6';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key');
    }

    // ── Main: Check if new farmer is a duplicate ─────
    public function checkDuplicate(array $newFarmer): array
    {
        // Get existing farmers (limit to same barangay for efficiency)
        $existing = Farmer::with('barangay')
            ->when($newFarmer['barangay_id'] ?? null, fn($q, $v) =>
                $q->where('barangay_id', $v)
            )
            ->limit(50)
            ->get()
            ->map(fn($f) => [
                'id'           => $f->id,
                'rsbsa_number' => $f->rsbsa_number,
                'full_name'    => $f->full_name,
                'sex'          => $f->sex,
                'birthdate'    => $f->birthdate?->format('Y-m-d'),
                'barangay'     => $f->barangay->name ?? '',
                'farm_area'    => $f->farm_area,
            ])->toArray();

        // If no existing farmers, no duplicate possible
        if (empty($existing)) {
            return [
                'is_duplicate'    => false,
                'confidence'      => 'none',
                'reason'          => 'No existing records in this barangay.',
                'matched_farmer'  => null,
            ];
        }

        // Build prompt for Claude
        $prompt = $this->buildPrompt($newFarmer, $existing);

        // Call Claude API
        $response = $this->callClaudeAPI($prompt);

        // Parse Claude's response
        return $this->parseResponse($response);
    }

    // ── Build the comparison prompt ───────────────────
    private function buildPrompt(
        array $newFarmer,
        array $existing
    ): string {
        $newFarmerJson   = json_encode($newFarmer, JSON_PRETTY_PRINT);
        $existingJson    = json_encode($existing,  JSON_PRETTY_PRINT);

        return <<<PROMPT
You are a duplicate detection system for a farmer registry in the Philippines.

Your task is to determine if the NEW FARMER RECORD is a duplicate of any existing record.

Consider these as DUPLICATES:
- Same RSBSA number (definite duplicate)
- Same full name + same barangay (even with minor spelling differences)
- Same name with common Filipino nicknames (e.g. "Juan" = "Juanito", "Maria" = "Mare")
- Same name + same birthdate
- Obvious typos in names (e.g. "Dela Cruz" = "De la Cruz")

Consider these as UNIQUE:
- Same first name but clearly different last name and barangay
- Different RSBSA numbers AND different names

NEW FARMER RECORD:
{$newFarmerJson}

EXISTING RECORDS IN SAME BARANGAY:
{$existingJson}

Respond ONLY in this exact JSON format, nothing else:
{
  "is_duplicate": true or false,
  "confidence": "high" or "medium" or "low" or "none",
  "reason": "Brief explanation in English",
  "matched_farmer_id": null or the ID of the matched existing farmer
}
PROMPT;
    }

    // ── Call Claude API ────────────────────────────────
    private function callClaudeAPI(string $prompt): string
    {
        try {
            $response = Http::withHeaders([
                'x-api-key'         => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->timeout(30)->post($this->apiUrl, [
                'model'      => $this->model,
                'max_tokens' => 256,
                'messages'   => [
                    [
                        'role'    => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

            if ($response->successful()) {
                return $response->json('content.0.text', '{}');
            }

            Log::error('Claude API error: ' . $response->body());
            return '{"is_duplicate":false,"confidence":"none",
                     "reason":"API error","matched_farmer_id":null}';

        } catch (\Exception $e) {
            Log::error('Claude API exception: ' . $e->getMessage());
            return '{"is_duplicate":false,"confidence":"none",
                     "reason":"API unreachable","matched_farmer_id":null}';
        }
    }

    // ── Parse Claude's JSON response ──────────────────
    private function parseResponse(string $raw): array
    {
        try {
            // Strip any accidental markdown backticks
            $clean = preg_replace('/```json|```/', '', $raw);
            $data  = json_decode(trim($clean), true);

            if (!$data) throw new \Exception('Invalid JSON');

            return [
                'is_duplicate'   => (bool) ($data['is_duplicate'] ?? false),
                'confidence'     => $data['confidence'] ?? 'none',
                'reason'         => $data['reason']
                                        ?? 'No reason provided.',
                'matched_farmer' => $data['matched_farmer_id'] ?? null,
            ];

        } catch (\Exception $e) {
            Log::error('Parse error: ' . $e->getMessage());
            return [
                'is_duplicate'   => false,
                'confidence'     => 'none',
                'reason'         => 'Could not parse AI response.',
                'matched_farmer' => null,
            ];
        }
    }

    // ── Batch check for CSV uploads ───────────────────
    public function batchCheck(array $rows): array
    {
        $results = [];

        foreach ($rows as $index => $row) {
            $result = $this->checkDuplicate($row);
            $results[$index] = $result;

            // Small delay to avoid rate limiting
            if ($index > 0 && $index % 10 === 0) {
                usleep(500000); // 0.5 second
            }
        }

        return $results;
    }
}