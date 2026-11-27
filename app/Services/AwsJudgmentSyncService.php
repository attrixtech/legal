<?php

namespace App\Services;

use App\Models\LegalPrecedent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AwsJudgmentSyncService
{
    protected string $baseUrl = 'https://indian-supreme-court-judgments.s3.ap-south-1.amazonaws.com';

    /**
     * Sync Supreme Court judgments metadata for a given year from AWS Open Data S3.
     */
    public function syncSupremeCourt(int $year = 2025, int $limit = 20): array
    {
        $listUrl = "{$this->baseUrl}/?list-type=2&prefix=metadata/json/year={$year}/&max-keys={$limit}";
        $response = Http::timeout(20)->get($listUrl);

        if (!$response->successful()) {
            throw new \RuntimeException("Failed to reach AWS S3 Open Data bucket (HTTP {$response->status()}).");
        }

        $xml = @simplexml_load_string($response->body());
        if ($xml === false) {
            throw new \RuntimeException('Invalid XML response from AWS S3 bucket.');
        }

        $synced = 0;
        $skipped = 0;

        foreach ($xml->Contents as $item) {
            $key = (string) $item->Key;
            if (!str_ends_with($key, '.json')) {
                continue;
            }

            $jsonRes = Http::timeout(15)->get("{$this->baseUrl}/{$key}");
            if (!$jsonRes->successful()) {
                $skipped++;
                continue;
            }

            $data = $jsonRes->json();
            if (!$data || empty($data['path'])) {
                $skipped++;
                continue;
            }

            $parsed = $this->parseRawHtml($data['raw_html'] ?? '', $data);
            $s3Path = $data['path'];
            $citYear = (int) ($data['citation_year'] ?? $year);

            LegalPrecedent::updateOrCreate(
                ['s3_path' => $s3Path],
                [
                    'source' => 'supreme_court',
                    'court_name' => 'Supreme Court of India',
                    'case_title' => Str::limit($parsed['case_title'] ?: "Supreme Court Case ({$s3Path})", 250),
                    'citation' => Str::limit($parsed['citation'], 145),
                    'case_number' => Str::limit($parsed['case_number'], 145),
                    'cnr_number' => Str::limit($parsed['cnr_number'], 55),
                    'decision_date' => $parsed['decision_date'],
                    'year' => $citYear,
                    'judges' => Str::limit($parsed['judges'], 250),
                    'disposal_nature' => Str::limit($parsed['disposal_nature'], 75),
                    'bench_strength' => Str::limit($parsed['bench_strength'], 45),
                    'issue_summary' => $parsed['issue_summary'],
                    'pdf_url' => "{$this->baseUrl}/data/pdf/year={$citYear}/english/{$s3Path}_EN.pdf",
                ]
            );

            $synced++;
        }

        return ['synced' => $synced, 'skipped' => $skipped];
    }

    protected function parseRawHtml(string $html, array $data): array
    {
        $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Case Title
        $caseTitle = '';
        if (preg_match('/<strong>(.*?)<\/strong>/is', $decoded, $m)) {
            $caseTitle = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

        // Citation
        $scr = '';
        if (preg_match('/class=[\'"]escrText[\'"]>(.*?)<\/span>/is', $decoded, $m)) {
            $scr = trim(strip_tags($m[1]));
        }
        $nc = $data['nc_display'] ?? '';
        $citation = trim(implode(' | ', array_filter([$scr, $nc])));

        // CNR
        $cnr = '';
        if (preg_match('/id=[\'"]cnr[\'"]\s+value=([^\s>]+)/is', $decoded, $m)) {
            $cnr = trim($m[1], "\"' ");
        }

        // Coram / Judges
        $judges = '';
        if (preg_match('/Coram\s*:\s*(.*?)<\/strong>/is', $decoded, $m)) {
            $cleanJudges = strip_tags(str_replace('*', '', $m[1]));
            $judges = trim(preg_replace('/\s+/', ' ', $cleanJudges));
        }

        // Issue for Consideration
        $issueSummary = '';
        if (preg_match('/Issue for Consideration(.*?)<strong\s+class=[\'"]caseDetailsTD[\'"]/is', $decoded, $m)) {
            $issueSummary = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        } elseif (preg_match('/<br>(.*?)<strong\s+class=[\'"]caseDetailsTD[\'"]/is', $decoded, $m)) {
            $issueSummary = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

        // Decision Date, Case No, Disposal Nature, Bench
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($decoded)));

        $decisionDate = null;
        if (preg_match('/Decision Date\s*:\s*(\d{2}-\d{2}-\d{4})/i', $plain, $m)) {
            try {
                $decisionDate = Carbon::createFromFormat('d-m-Y', $m[1])->format('Y-m-d');
            } catch (\Exception $e) {
                $decisionDate = null;
            }
        }

        $caseNumber = '';
        if (preg_match('/Case No\s*:\s*(.*?)\s*\|\s*Disposal Nature/i', $plain, $m)) {
            $caseNumber = trim($m[1]);
        }

        $disposalNature = '';
        if (preg_match('/Disposal Nature\s*:\s*(.*?)\s*\|\s*Bench/i', $plain, $m)) {
            $disposalNature = trim($m[1]);
        }

        $benchStrength = '';
        if (preg_match('/Bench\s*:\s*(\d+\s*Judges?)/i', $plain, $m)) {
            $benchStrength = trim($m[1]);
        }

        return [
            'case_title' => $caseTitle,
            'citation' => $citation,
            'cnr_number' => $cnr,
            'judges' => $judges,
            'issue_summary' => $issueSummary,
            'decision_date' => $decisionDate,
            'case_number' => $caseNumber,
            'disposal_nature' => $disposalNature,
            'bench_strength' => $benchStrength,
        ];
    }
}
