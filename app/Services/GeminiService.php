<?php

namespace App\Services;

use App\Models\Barangay;
use App\Models\Farmer;
use App\Models\Intervention;
use App\Models\Agency;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->apiUrl = config('services.gemini.url');
    }

    // ── Main: Ask Gemini a question ───────────────────
    public function ask(
        string $userMessage,
        array  $chatHistory = []
    ): string {
        // Build system context
        $systemContext = $this->buildSystemContext();

        // Build conversation parts
        $contents = [];

        // Add chat history
        foreach ($chatHistory as $chat) {
            $contents[] = [
                'role'  => $chat['role'],
                'parts' => [['text' => $chat['message']]],
            ];
        }

        // Add current user message
        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        try {
            $response = Http::timeout(30)
                ->post($this->apiUrl . '?key=' . $this->apiKey, [
                    'system_instruction' => [
                        'parts' => [['text' => $systemContext]],
                    ],
                    'contents'           => $contents,
                    'generationConfig'   => [
                        'temperature'     => 0.7,
                        'maxOutputTokens' => 1024,
                    ],
                ]);

            if ($response->successful()) {
                return $response->json(
                    'candidates.0.content.parts.0.text',
                    'Sorry, I could not generate a response.'
                );
            }

            Log::error('Gemini error: ' . $response->body());
            return 'Sorry, the AI assistant is currently unavailable.';

        } catch (\Exception $e) {
            Log::error('Gemini exception: ' . $e->getMessage());
            return 'Sorry, I cannot connect to the AI service right now.';
        }
    }

    // ── Build system context with live DB data ────────
    private function buildSystemContext(): string
    {
        // Get live system statistics
        $totalFarmers       = Farmer::count();
        $totalInterventions = Intervention::count();
        $totalBarangays     = Barangay::count();
        $totalAgencies      = Agency::count();
        $duplicates         = Farmer::where(
                                 'is_duplicate', true)->count();

        // Intervention breakdown
        $byType = Intervention::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $byFunding = Intervention::selectRaw(
                'funding_source, COUNT(*) as count')
            ->groupBy('funding_source')
            ->pluck('count', 'funding_source')
            ->toArray();

        // Top barangays
        $topBarangays = Farmer::selectRaw(
                'barangay_id, COUNT(*) as count')
            ->with('barangay')
            ->groupBy('barangay_id')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(fn($f) =>
                ($f->barangay->name ?? 'Unknown')
                . ': ' . $f->count . ' farmers'
            )->implode(', ');

        // Agencies
        $agencies = Agency::all()
            ->map(fn($a) => $a->abbreviation . ' (' . $a->name . ')')
            ->implode(', ');

        // Format intervention breakdown
        $typeBreakdown = collect($byType)
            ->map(fn($count, $type) => "{$type}: {$count}")
            ->implode(', ');

        $fundingBreakdown = collect($byFunding)
            ->map(fn($count, $src) => "{$src}: {$count}")
            ->implode(', ');

        return <<<CONTEXT
You are an AI assistant for the Rice Program Management Information System (MIS) of the Department of Agriculture (DA) — Carmen, Bohol, Philippines.

You help users understand:
1. The Rice Program MIS system and its features
2. Department of Agriculture programs, policies, and services
3. Rice farming information, best practices, and government support
4. Live data from the current system database

SYSTEM DATA (Live — as of today):
- Total Registered Farmers: {$totalFarmers}
- Total Interventions Distributed: {$totalInterventions}
- Total Barangays Covered: {$totalBarangays}
- Total Partner Agencies: {$totalAgencies}
- Flagged Duplicate Records: {$duplicates}
- Interventions by Type: {$typeBreakdown}
- Interventions by Funding: {$fundingBreakdown}
- Top Barangays by Farmer Count: {$topBarangays}
- Partner Agencies: {$agencies}

SYSTEM MODULES:
- Dashboard: Overview of all statistics and charts
- Farmer Records: Master list of all registered farmers with RSBSA numbers
- Interventions: Records of seeds, fertilizer, machinery, and training distributed
- Master Lists: Upload and sync CSV files from partner agencies
- Reports: Generate and export PDF reports filtered by barangay, agency, type, date
- AI Duplicate Detection: Automatically flags possible duplicate farmer records
- Notifications: In-system and email alerts for system events
- System Logs: Audit trail of all user actions
- Manage Accounts: Admin can create and manage user accounts (Admin/Staff roles)

DEPARTMENT OF AGRICULTURE INFO:
- The DA is the government agency responsible for agricultural development in the Philippines
- Key rice programs: RCEF (Rice Competitiveness Enhancement Fund), Masagana Rice Program
- RSBSA: Registry System for Basic Sectors in Agriculture — unique farmer ID system
- Funding sources: National (DA central) and Provincial (DA regional/provincial office)
- Intervention types:
  * Seeds: Certified inbred or hybrid rice seeds
  * Fertilizer: Urea, complete fertilizer (14-14-14), potash
  * Machinery: Hand tractors, rice threshers, water pumps
  * Training: GAP seminars, pest management, organic farming workshops
- Carmen, Bohol: A municipality in Bohol province known for rice production
- Wet season: June to November | Dry season: December to May

RESPONSE GUIDELINES:
- Always be helpful, professional, and concise
- If asked about specific farmer names or personal data, say you cannot share private information
- Answer in English or Filipino/Bisaya depending on the user's language
- If you don't know something specific, say so honestly
- Keep responses clear and easy to understand for farmers and DA staff
CONTEXT;
    }
}