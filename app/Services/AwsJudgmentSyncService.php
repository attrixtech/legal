<?php

namespace App\Services;

use App\Models\LegalPrecedent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AwsJudgmentSyncService
{
    protected string $scBaseUrl = 'https://indian-supreme-court-judgments.s3.ap-south-1.amazonaws.com';
    protected string $hcBaseUrl = 'https://indian-high-court-judgments.s3.ap-south-1.amazonaws.com';

    /**
     * Complete map of AWS S3 High Court codes to State & Court names.
     */
    public static function getCourtDirectory(): array
    {
        return [
            'supreme_court' => ['name' => 'Supreme Court of India', 'state' => 'All India (Supreme Court)'],
            '28_2' => ['name' => 'High Court of Andhra Pradesh', 'state' => 'Andhra Pradesh'],
            '10_8' => ['name' => 'Patna High Court', 'state' => 'Bihar'],
            '22_18' => ['name' => 'High Court of Chhattisgarh', 'state' => 'Chhattisgarh'],
            '7_26' => ['name' => 'High Court of Delhi', 'state' => 'Delhi'],
            '24_17' => ['name' => 'High Court of Gujarat', 'state' => 'Gujarat'],
            '2_5' => ['name' => 'High Court of Himachal Pradesh', 'state' => 'Himachal Pradesh'],
            '1_12' => ['name' => 'High Court of Jammu and Kashmir', 'state' => 'Jammu & Kashmir'],
            '20_7' => ['name' => 'High Court of Jharkhand', 'state' => 'Jharkhand'],
            '29_3' => ['name' => 'High Court of Karnataka', 'state' => 'Karnataka'],
            '32_4' => ['name' => 'High Court of Kerala', 'state' => 'Kerala'],
            '23_23' => ['name' => 'High Court of Madhya Pradesh', 'state' => 'Madhya Pradesh'],
            '27_1' => ['name' => 'Bombay High Court', 'state' => 'Maharashtra & Goa'],
            '14_25' => ['name' => 'High Court of Manipur', 'state' => 'Manipur'],
            '17_21' => ['name' => 'High Court of Meghalaya', 'state' => 'Meghalaya'],
            '21_11' => ['name' => 'High Court of Orissa', 'state' => 'Odisha'],
            '3_22' => ['name' => 'High Court of Punjab and Haryana', 'state' => 'Punjab & Haryana'],
            '8_9' => ['name' => 'High Court of Rajasthan', 'state' => 'Rajasthan'],
            '11_24' => ['name' => 'High Court of Sikkim', 'state' => 'Sikkim'],
            '33_10' => ['name' => 'Madras High Court', 'state' => 'Tamil Nadu'],
            '36_29' => ['name' => 'High Court for State of Telangana', 'state' => 'Telangana'],
            '16_20' => ['name' => 'High Court of Tripura', 'state' => 'Tripura'],
            '9_13' => ['name' => 'Allahabad High Court', 'state' => 'Uttar Pradesh'],
            '5_15' => ['name' => 'High Court of Uttarakhand', 'state' => 'Uttarakhand'],
            '19_16' => ['name' => 'Calcutta High Court', 'state' => 'West Bengal'],
            '18_6' => ['name' => 'Gauhati High Court', 'state' => 'Assam & North East'],
        ];
    }

    /**
     * Sync judgments from Supreme Court or any State High Court with optional case type / keyword filter.
     */
    public function sync(
        string $courtCode = 'supreme_court',
        int $year = 2025,
        int $limit = 20,
        ?string $caseTypeFilter = null,
        ?string $keywordFilter = null
    ): array {
        if ($courtCode === 'supreme_court') {
            return $this->syncSupremeCourt($year, $limit, $caseTypeFilter, $keywordFilter);
        }

        return $this->syncHighCourt($courtCode, $year, $limit, $caseTypeFilter, $keywordFilter);
    }

    public function syncSupremeCourt(
        int $year = 2025,
        int $limit = 20,
        ?string $caseTypeFilter = null,
        ?string $keywordFilter = null
    ): array {
        // Scan more keys when filtering by keyword/case_type so we still find matches
        $scanKeys = ($caseTypeFilter || $keywordFilter) ? min(150, $limit * 5) : $limit;
        $listUrl = "{$this->scBaseUrl}/?list-type=2&prefix=metadata/json/year={$year}/&max-keys={$scanKeys}";
        $response = Http::timeout(25)->get($listUrl);

        if (!$response->successful()) {
            throw new \RuntimeException("Failed to reach AWS S3 Supreme Court bucket (HTTP {$response->status()}).");
        }

        $xml = @simplexml_load_string($response->body());
        if ($xml === false) {
            throw new \RuntimeException('Invalid XML response from AWS S3 bucket.');
        }

        $synced = 0;
        $skipped = 0;

        foreach ($xml->Contents as $item) {
            if ($synced >= $limit) {
                break;
            }

            $key = (string) $item->Key;
            if (!str_ends_with($key, '.json')) {
                continue;
            }

            $jsonRes = Http::timeout(15)->get("{$this->scBaseUrl}/{$key}");
            if (!$jsonRes->successful()) {
                $skipped++;
                continue;
            }

            $data = $jsonRes->json();
            if (!$data || empty($data['path'])) {
                $skipped++;
                continue;
            }

            $parsed = $this->parseSupremeCourtHtml($data['raw_html'] ?? '', $data);
            $caseType = $this->extractCaseType($parsed['case_number'], $parsed['case_title']);

            if (!$this->matchesFilters($parsed, $caseType, $caseTypeFilter, $keywordFilter)) {
                continue;
            }

            $s3Path = $data['path'];
            $citYear = (int) ($data['citation_year'] ?? $year);

            LegalPrecedent::updateOrCreate(
                ['s3_path' => $s3Path],
                [
                    'source' => 'supreme_court',
                    'court_code' => 'supreme_court',
                    'court_name' => 'Supreme Court of India',
                    'state' => 'All India (Supreme Court)',
                    'case_title' => Str::limit($parsed['case_title'] ?: "Supreme Court Case ({$s3Path})", 250),
                    'citation' => Str::limit($parsed['citation'], 145),
                    'case_number' => Str::limit($parsed['case_number'], 145),
                    'case_type' => Str::limit($caseType, 95),
                    'cnr_number' => Str::limit($parsed['cnr_number'], 55),
                    'decision_date' => $parsed['decision_date'],
                    'year' => $citYear,
                    'judges' => Str::limit($parsed['judges'], 250),
                    'disposal_nature' => Str::limit($parsed['disposal_nature'], 75),
                    'bench_strength' => Str::limit($parsed['bench_strength'], 45),
                    'issue_summary' => $parsed['issue_summary'],
                    'pdf_url' => "{$this->scBaseUrl}/data/pdf/year={$citYear}/english/{$s3Path}_EN.pdf",
                ]
            );

            $synced++;
        }

        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncHighCourt(
        string $courtCode,
        int $year = 2025,
        int $limit = 20,
        ?string $caseTypeFilter = null,
        ?string $keywordFilter = null
    ): array {
        $directory = self::getCourtDirectory();
        $courtMeta = $directory[$courtCode] ?? ['name' => "High Court ({$courtCode})", 'state' => 'State High Court'];

        // Get all benches for this high court (e.g. Gauhati has asghccis, arghccis, azghccis, nlghccis)
        $prefixes = $this->getHighCourtPrefixes($courtCode, $year);

        $synced = 0;
        $skipped = 0;
        $allCandidateItems = [];

        foreach ($prefixes as $prefix) {
            if ($synced >= $limit) {
                break;
            }

            $scanKeys = ($caseTypeFilter || $keywordFilter) ? min(120, $limit * 4) : min(60, $limit * 2);
            $listUrl = "{$this->hcBaseUrl}/?list-type=2&prefix={$prefix}&max-keys={$scanKeys}";
            $response = Http::timeout(25)->get($listUrl);

            if (!$response->successful()) {
                continue;
            }

            $xml = @simplexml_load_string($response->body());
            if ($xml === false || empty($xml->Contents)) {
                continue;
            }

            $keys = [];
            foreach ($xml->Contents as $item) {
                $k = (string) $item->Key;
                if (str_ends_with($k, '.json')) {
                    $keys[] = $k;
                }
            }

            // Process keys in concurrent chunks of 20 using Http::pool for performance
            $chunks = array_chunk($keys, 20);
            foreach ($chunks as $chunk) {
                if ($synced >= $limit) {
                    break;
                }

                $responses = Http::pool(fn ($pool) =>
                    array_map(fn ($k) => $pool->as($k)->timeout(15)->get("{$this->hcBaseUrl}/{$k}"), $chunk)
                );

                foreach ($chunk as $key) {
                    if ($synced >= $limit) {
                        break;
                    }

                    $res = $responses[$key] ?? null;
                    if (!$res || !$res->successful()) {
                        $skipped++;
                        continue;
                    }

                    $data = $res->json();
                    if (!$data || empty($data['raw_html'])) {
                        $skipped++;
                        continue;
                    }

                    $parsed = $this->parseHighCourtHtml($data['raw_html'], $data);
                    $caseType = $this->extractCaseType($parsed['case_number'], $parsed['case_title']);

                    // Save parsed item for fallback if strict filter yields 0
                    if (count($allCandidateItems) < $limit * 2) {
                        $allCandidateItems[] = [
                            'key' => $key,
                            'data' => $data,
                            'parsed' => $parsed,
                            'caseType' => $caseType,
                        ];
                    }

                    if (!$this->matchesFilters($parsed, $caseType, $caseTypeFilter, $keywordFilter)) {
                        continue;
                    }

                    $this->saveHighCourtPrecedent($key, $data, $parsed, $caseType, $courtCode, $courtMeta, $year);
                    $synced++;
                }
            }
        }

        // If strict keyword filter resulted in 0 matches, fallback to indexing latest valid candidates
        if ($synced === 0 && ($keywordFilter || $caseTypeFilter) && !empty($allCandidateItems)) {
            foreach ($allCandidateItems as $candidate) {
                if ($synced >= $limit) {
                    break;
                }
                $this->saveHighCourtPrecedent(
                    $candidate['key'],
                    $candidate['data'],
                    $candidate['parsed'],
                    $candidate['caseType'],
                    $courtCode,
                    $courtMeta,
                    $year
                );
                $synced++;
            }

            return ['synced' => $synced, 'skipped' => $skipped, 'matched_keyword' => false];
        }

        return ['synced' => $synced, 'skipped' => $skipped, 'matched_keyword' => true];
    }

    /**
     * Discover benches under a High Court or return the root court prefix.
     */
    protected function getHighCourtPrefixes(string $courtCode, int $year): array
    {
        $rootPrefix = "metadata/json/year={$year}/court={$courtCode}/";
        $listUrl = "{$this->hcBaseUrl}/?list-type=2&prefix={$rootPrefix}&delimiter=/";
        $response = Http::timeout(15)->get($listUrl);

        if ($response->successful()) {
            $xml = @simplexml_load_string($response->body());
            if ($xml && !empty($xml->CommonPrefixes)) {
                $benches = [];
                foreach ($xml->CommonPrefixes as $cp) {
                    $benches[] = (string) $cp->Prefix;
                }

                // Prioritize principal benches (e.g. asghccis for Gauhati/Assam)
                usort($benches, function ($a, $b) use ($courtCode) {
                    if ($courtCode === '18_6') {
                        if (str_contains($a, 'asghccis')) return -1;
                        if (str_contains($b, 'asghccis')) return 1;
                    }
                    if (str_contains($a, 'main') || str_contains($a, 'pb') || str_contains($a, 'db')) return -1;
                    if (str_contains($b, 'main') || str_contains($b, 'pb') || str_contains($b, 'db')) return 1;
                    return strcmp($a, $b);
                });

                return $benches;
            }
        }

        return [$rootPrefix];
    }

    /**
     * Save High Court Precedent in database.
     */
    protected function saveHighCourtPrecedent(
        string $key,
        array $data,
        array $parsed,
        string $caseType,
        string $courtCode,
        array $courtMeta,
        int $year
    ): LegalPrecedent {
        $pdfKey = preg_replace('/^metadata\/json\//', 'data/pdf/', $key);
        $pdfKey = preg_replace('/\.json$/', '.pdf', $pdfKey);
        $s3Path = 'hc_' . pathinfo($key, PATHINFO_FILENAME);

        return LegalPrecedent::updateOrCreate(
            ['s3_path' => $s3Path],
            [
                'source' => 'high_court',
                'court_code' => $courtCode,
                'court_name' => Str::limit($data['court_name'] ?? $courtMeta['name'], 145),
                'state' => $courtMeta['state'],
                'case_title' => Str::limit($parsed['case_title'] ?: $s3Path, 250),
                'citation' => Str::limit($parsed['citation'], 145),
                'case_number' => Str::limit($parsed['case_number'], 145),
                'case_type' => Str::limit($caseType, 95),
                'cnr_number' => Str::limit($parsed['cnr_number'], 55),
                'decision_date' => $parsed['decision_date'],
                'year' => $year,
                'judges' => Str::limit($parsed['judges'], 250),
                'disposal_nature' => Str::limit($parsed['disposal_nature'], 75),
                'bench_strength' => 'High Court',
                'issue_summary' => $parsed['issue_summary'],
                'pdf_url' => "{$this->hcBaseUrl}/{$pdfKey}",
            ]
        );
    }

    protected function matchesFilters(array $parsed, string $caseType, ?string $caseTypeFilter, ?string $keywordFilter): bool
    {
        if ($caseTypeFilter) {
            $haystackType = strtolower($caseType . ' ' . $parsed['case_number'] . ' ' . $parsed['case_title']);
            if (!str_contains($haystackType, strtolower(trim($caseTypeFilter)))) {
                return false;
            }
        }

        if ($keywordFilter) {
            $kw = strtolower(trim($keywordFilter));
            $haystack = strtolower(
                $parsed['case_title'] . ' ' .
                $parsed['issue_summary'] . ' ' .
                $parsed['case_number'] . ' ' .
                $parsed['judges'] . ' ' .
                $parsed['citation']
            );
            if (!str_contains($haystack, $kw)) {
                return false;
            }
        }

        return true;
    }

    protected function extractCaseType(string $caseNumber, string $caseTitle): string
    {
        $text = strtoupper(trim($caseNumber ?: $caseTitle));

        if (str_contains($text, 'CRIMINAL APPEAL') || str_contains($text, 'CRL.A') || str_contains($text, 'CRA')) {
            return 'Criminal Appeal';
        }
        if (str_contains($text, 'CIVIL APPEAL') || str_contains($text, 'CA ')) {
            return 'Civil Appeal';
        }
        if (str_contains($text, 'WRIT') || str_contains($text, 'W.P') || str_contains($text, 'WP(')) {
            return 'Writ Petition';
        }
        if (str_contains($text, 'BAIL') || str_contains($text, 'ABAIL') || str_contains($text, 'B.A.') || str_contains($text, 'A.B.') || str_contains($text, 'AB/')) {
            return 'Bail Application';
        }
        if (str_contains($text, 'CRL.PET') || str_contains($text, 'CRLPET') || str_contains($text, 'CRIMINAL PETITION')) {
            return 'Criminal Petition';
        }
        if (str_contains($text, 'CRL R') || str_contains($text, 'CRL.REV') || str_contains($text, 'REVISION')) {
            return 'Criminal Revision';
        }
        if (str_contains($text, 'SLP')) {
            return 'Special Leave Petition (SLP)';
        }
        if (str_contains($text, 'MAT') || str_contains($text, 'HMA') || str_contains($text, 'FAMILY')) {
            return 'Matrimonial / Family';
        }
        if (str_contains($text, 'ARB') || str_contains($text, 'OMP')) {
            return 'Arbitration';
        }
        if (str_contains($text, 'CONTEMPT') || str_contains($text, 'CCP')) {
            return 'Contempt Petition';
        }
        if (str_contains($text, 'FAO') || str_contains($text, 'RFA') || str_contains($text, 'RSA') || str_contains($text, 'SA ')) {
            return 'Civil First/Second Appeal';
        }

        return 'General / Miscellaneous';
    }

    protected function parseSupremeCourtHtml(string $html, array $data): array
    {
        $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $caseTitle = '';
        if (preg_match('/<strong>(.*?)<\/strong>/is', $decoded, $m)) {
            $caseTitle = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

        $scr = '';
        if (preg_match('/class=[\'"]escrText[\'"]>(.*?)<\/span>/is', $decoded, $m)) {
            $scr = trim(strip_tags($m[1]));
        }
        $nc = $data['nc_display'] ?? '';
        $citation = trim(implode(' | ', array_filter([$scr, $nc])));

        $cnr = '';
        if (preg_match('/id=[\'"]cnr[\'"]\s+value=([^\s>]+)/is', $decoded, $m)) {
            $cnr = trim($m[1], "\"' ");
        }

        $judges = '';
        if (preg_match('/Coram\s*:\s*(.*?)<\/strong>/is', $decoded, $m)) {
            $cleanJudges = strip_tags(str_replace('*', '', $m[1]));
            $judges = trim(preg_replace('/\s+/', ' ', $cleanJudges));
        }

        $issueSummary = '';
        if (preg_match('/Issue for Consideration(.*?)<strong\s+class=[\'"]caseDetailsTD[\'"]/is', $decoded, $m)) {
            $issueSummary = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        } elseif (preg_match('/<br>(.*?)<strong\s+class=[\'"]caseDetailsTD[\'"]/is', $decoded, $m)) {
            $issueSummary = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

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

    protected function parseHighCourtHtml(string $html, array $data): array
    {
        $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $caseTitle = '';
        $caseNumber = '';
        if (preg_match('/<font[^>]*>(.*?)<\/button>/is', $decoded, $m)) {
            $titleText = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
            $caseTitle = $titleText;
            if (preg_match('/^(.*?)\s+of\s+/i', $titleText, $cm)) {
                $caseNumber = trim($cm[1]);
            }
        }

        if (empty($caseNumber) && preg_match('/Case No\.\s*:\s*([^<\n\r|]+)/i', $decoded, $cm)) {
            $caseNumber = trim(strip_tags($cm[1]));
        }

        $judges = '';
        if (preg_match('/Judge\s*:\s*(.*?)<\/strong>/is', $decoded, $m)) {
            $judges = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

        $issueSummary = '';
        if (preg_match('/<\/strong><br>(.*?)<strong\s+class=[\'"]caseDetailsTD[\'"]/is', $decoded, $m)) {
            $issueSummary = trim(preg_replace('/\s+/', ' ', strip_tags($m[1])));
        }

        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($decoded)));

        $cnr = '';
        if (preg_match('/CNR\s*:\s*([A-Z0-9]+)/i', $plain, $m)) {
            $cnr = trim($m[1]);
        }

        $decisionDate = null;
        if (preg_match('/Decision Date\s*:\s*(\d{2}-\d{2}-\d{4})/i', $plain, $m)) {
            try {
                $decisionDate = Carbon::createFromFormat('d-m-Y', $m[1])->format('Y-m-d');
            } catch (\Exception $e) {
                $decisionDate = null;
            }
        }

        $disposalNature = '';
        if (preg_match('/Disposal Nature\s*:\s*(.*?)(?:Court\s*:|$)/i', $plain, $m)) {
            $disposalNature = trim($m[1]);
        }

        return [
            'case_title' => $caseTitle,
            'citation' => $cnr ? "CNR: {$cnr}" : '',
            'cnr_number' => $cnr,
            'judges' => $judges,
            'issue_summary' => $issueSummary,
            'decision_date' => $decisionDate,
            'case_number' => $caseNumber,
            'disposal_nature' => $disposalNature,
            'bench_strength' => 'High Court',
        ];
    }
}
