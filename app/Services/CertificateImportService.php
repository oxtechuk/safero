<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use ZipArchive;

class CertificateImportService
{
    /**
     * Generate an Excel-compatible CSV template with UTF-8 BOM and sample rows.
     */
    public function generateTemplateCsv(): string
    {
        $headers = [
            'customer_name',
            'equipment_type',
            'equipment_description',
            'capacity',
            'manufacturer',
            'model',
            'chassis_no',
            'examination_address',
            'thorough_examination_date',
            'next_examination_due_date',
            'reference_standard',
            'order_no',
            'tests_carried_out',
            'is_safe_to_operate',
            'include_checklist',
            'certificate_number',
        ];

        $sampleRows = [
            [
                'شركة الإسكندرية للأوناش البحرية',
                'crane',
                'Mobile Telescopic Crane 50T (ونش تلسكوبي متنقل)',
                '50 Ton',
                'Kato Works Ltd.',
                'NK-500E-V',
                'KAT-88921-2024',
                'ميناء الدخيلة - الإسكندرية',
                now()->format('Y-m-d'),
                now()->addMonths(6)->subDay()->format('Y-m-d'),
                'BS EN 13000, LOLER 1998',
                'ORD-2026-001',
                'Thorough visual inspection, operational test and safety limit switches verification in accordance with BS EN 13000.',
                'Yes',
                'Yes',
                '',
            ],
            [
                'شركة المقاولون العرب - فرع الإسكندرية',
                'accessory',
                'Webbing Sling Flat Duplex 5T x 6M (واير قماش دوبلكس)',
                '5 Ton',
                'SpanSet Safety',
                'DUP-5T-6M',
                'WS-7712-A',
                'موقع مشروع كوبري 45 - الإسكندرية',
                now()->format('Y-m-d'),
                now()->addMonths(6)->subDay()->format('Y-m-d'),
                'BS EN 1492-1',
                'ORD-2026-002',
                'Visual examination and dimensional proof test in accordance with standard BS EN 1492-1.',
                'Yes',
                'No',
                '',
            ],
        ];

        $fp = fopen('php://temp', 'r+');

        // Prepend UTF-8 BOM so Microsoft Excel correctly displays Arabic text without gibberish
        fwrite($fp, "\xEF\xBB\xBF");

        fputcsv($fp, $headers);
        foreach ($sampleRows as $row) {
            fputcsv($fp, $row);
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $csv;
    }

    /**
     * Import certificates from uploaded file (CSV, TXT, or XLSX).
     *
     * @return array{imported: int, skipped: int, errors: array<int, string>, certificates: array<int, Certificate>}
     */
    public function import(UploadedFile $file, ?int $userId = null): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        $rows = [];
        if ($extension === 'xlsx') {
            $rows = $this->parseXlsx($path);
        } else {
            $rows = $this->parseCsv($path);
        }

        return $this->processRows($rows, $userId);
    }

    /**
     * Parse CSV file with delimiter autodetection and BOM stripping.
     *
     * @return array<int, array<string, mixed>>
     */
    public function parseCsv(string $path): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            return [];
        }

        // Strip UTF-8 BOM if present
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        if (empty($lines)) {
            return [];
        }

        // Detect delimiter
        $firstLine = $lines[0];
        $delimiter = ',';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        }

        $headerRow = str_getcsv(array_shift($lines), $delimiter);
        $headers = array_map([$this, 'normalizeHeader'], $headerRow);

        $parsedRows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $values = str_getcsv($line, $delimiter);
            if (count(array_filter($values)) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = isset($values[$index]) ? trim($values[$index]) : null;
            }
            $parsedRows[] = $row;
        }

        return $parsedRows;
    }

    /**
     * Parse XLSX file natively using PHP ZipArchive and SimpleXML without external packages.
     *
     * @return array<int, array<string, mixed>>
     */
    public function parseXlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return [];
        }

        // 1. Extract shared strings if present
        $sharedStrings = [];
        $stringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($stringsXml) {
            $xml = @simplexml_load_string($stringsXml);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Extract first sheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if (! $sheetXml) {
            $zip->close();

            return [];
        }

        $xml = @simplexml_load_string($sheetXml);
        $zip->close();

        if (! $xml || ! isset($xml->sheetData->row)) {
            return [];
        }

        $rawGrid = [];
        foreach ($xml->sheetData->row as $r) {
            $rowNum = (int) $r['r'];
            $rowValues = [];
            foreach ($r->c as $c) {
                $cellRef = (string) $c['r'];
                $colIndex = $this->columnLetterToIndex(preg_replace('/[0-9]/', '', $cellRef));
                $cellType = (string) $c['t'];
                $val = (string) $c->v;

                if ($cellType === 's' && isset($sharedStrings[(int) $val])) {
                    $val = $sharedStrings[(int) $val];
                }

                $rowValues[$colIndex] = trim($val);
            }
            ksort($rowValues);
            $rawGrid[] = $rowValues;
        }

        if (empty($rawGrid)) {
            return [];
        }

        $headerRow = array_shift($rawGrid);
        $headers = [];
        foreach ($headerRow as $colIdx => $title) {
            $headers[$colIdx] = $this->normalizeHeader((string) $title);
        }

        $parsedRows = [];
        foreach ($rawGrid as $rowValues) {
            if (empty(array_filter($rowValues))) {
                continue;
            }
            $row = [];
            foreach ($headers as $colIdx => $header) {
                $row[$header] = isset($rowValues[$colIdx]) ? $rowValues[$colIdx] : null;
            }
            $parsedRows[] = $row;
        }

        return $parsedRows;
    }

    /**
     * Process parsed row array into Certificate records.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return array{imported: int, skipped: int, errors: array<int, string>, certificates: array<int, Certificate>}
     */
    public function processRows(array $rows, ?int $userId = null): array
    {
        $imported = [];
        $skipped = 0;
        $errors = [];

        foreach ($rows as $idx => $row) {
            $rowNum = $idx + 2; // Accounting for 1-based index and header line

            $customerName = trim($row['customer_name'] ?? '');
            if (empty($customerName)) {
                $errors[] = "السطر #{$rowNum}: تم تجاهل السجل لعدم وجود اسم العميل.";
                $skipped++;

                continue;
            }

            try {
                // Find or create customer
                $customer = Customer::firstOrCreate(
                    ['name' => $customerName],
                    [
                        'address' => $row['examination_address'] ?? 'مقر العميل',
                        'phone' => null,
                        'email' => null,
                        'is_active' => true,
                    ]
                );

                // Equipment Type
                $type = strtolower(trim($row['equipment_type'] ?? 'crane'));
                if (! in_array($type, ['crane', 'accessory', 'general'])) {
                    if (str_contains($type, 'ونش') || str_contains($type, 'رافعة')) {
                        $type = 'crane';
                    } elseif (str_contains($type, 'واير') || str_contains($type, 'ملحق') || str_contains($type, 'سلسلة')) {
                        $type = 'accessory';
                    } else {
                        $type = 'general';
                    }
                }

                // Examination Date
                $examDate = $this->parseDate($row['thorough_examination_date'] ?? null) ?? Carbon::today();
                $nextDueDate = $this->parseDate($row['next_examination_due_date'] ?? null)
                    ?? (clone $examDate)->addMonths(6)->subDay();

                // Certificate Number: use provided or generate sequence
                $certNo = trim($row['certificate_number'] ?? '');
                if (empty($certNo)) {
                    $certNo = Certificate::generateNextNumber($examDate->toDateString());
                } else {
                    // Check if duplicate exists
                    if (Certificate::where('certificate_number', $certNo)->exists()) {
                        $certNo = Certificate::generateNextNumber($examDate->toDateString());
                    }
                }

                // Boolean flags
                $isSafe = $this->parseBoolean($row['is_safe_to_operate'] ?? 'yes', true);
                $includeChecklist = $this->parseBoolean($row['include_checklist'] ?? 'yes', true);

                $checklistItems = ($type === 'crane') ? Certificate::defaultCraneChecklist() : [];

                $certificate = Certificate::create([
                    'uuid' => (string) Str::uuid(),
                    'certificate_number' => $certNo,
                    'order_no' => $row['order_no'] ?? null,
                    'customer_id' => $customer->id,
                    'examination_address' => $row['examination_address'] ?? $customer->address,
                    'thorough_examination_date' => $examDate,
                    'next_examination_due_date' => $nextDueDate,
                    'reference_standard' => $row['reference_standard'] ?? 'BS EN 13000, LOLER 1998',
                    'equipment_description' => $row['equipment_description'] ?? 'Lifting Equipment',
                    'equipment_type' => $type,
                    'manufacturer' => $row['manufacturer'] ?? null,
                    'model' => $row['model'] ?? null,
                    'capacity' => $row['capacity'] ?? null,
                    'chassis_no' => $row['chassis_no'] ?? null,
                    'checklist_items' => $checklistItems,
                    'include_checklist' => $includeChecklist,
                    'tests_carried_out' => $row['tests_carried_out'] ?? 'Thorough visual inspection and operational safety verification.',
                    'is_safe_to_operate' => $isSafe,
                    'defect_identification' => 'None',
                    'is_defect_danger_to_process' => false,
                    'repair_particulars' => 'None',
                    'quantity' => 1,
                    'is_first_examination_after_installation' => false,
                    'was_examination_within_6_months' => true,
                    'has_equipment_installed_correctly' => true,
                    'was_examination_within_12_months' => false,
                    'in_accordance_with_scheme' => true,
                    'after_exceptional_circumstances' => false,
                    'issuer_name' => auth()->user()?->name ?? 'Admin Safero',
                    'authenticator_name' => 'Eng. Technical Manager (ISO 17020)',
                    'status' => 'issued',
                    'created_by' => $userId ?? auth()->id(),
                ]);

                $imported[] = $certificate;
            } catch (\Throwable $e) {
                $errors[] = "السطر #{$rowNum}: خطأ أثناء استيراد الشهادة: ".$e->getMessage();
                $skipped++;
            }
        }

        return [
            'imported' => count($imported),
            'skipped' => $skipped,
            'errors' => $errors,
            'certificates' => $imported,
        ];
    }

    /**
     * Map Arabic/English column titles to internal field keys.
     */
    private function normalizeHeader(string $title): string
    {
        $clean = trim(mb_strtolower($title, 'UTF-8'));
        $clean = str_replace(['-', ' '], '_', $clean);

        $map = [
            'customer_name' => 'customer_name',
            'customer' => 'customer_name',
            'اسم_العميل' => 'customer_name',
            'العميل' => 'customer_name',
            'اسم_الشركة' => 'customer_name',

            'equipment_type' => 'equipment_type',
            'نوع_المعدة' => 'equipment_type',
            'النوع' => 'equipment_type',
            'type' => 'equipment_type',

            'equipment_description' => 'equipment_description',
            'وصف_المعدة' => 'equipment_description',
            'المعدة' => 'equipment_description',
            'description' => 'equipment_description',

            'capacity' => 'capacity',
            'الحمولة' => 'capacity',
            'swl' => 'capacity',
            'سعة_الرفع' => 'capacity',

            'manufacturer' => 'manufacturer',
            'الشركة_المصنعة' => 'manufacturer',
            'المصنع' => 'manufacturer',

            'model' => 'model',
            'الموديل' => 'model',
            'طراز' => 'model',

            'chassis_no' => 'chassis_no',
            'رقم_الشاسيه' => 'chassis_no',
            'الرقم_التسلسلي' => 'chassis_no',
            'serial_no' => 'chassis_no',

            'examination_address' => 'examination_address',
            'موقع_الفحص' => 'examination_address',
            'العنوان' => 'examination_address',
            'address' => 'examination_address',

            'thorough_examination_date' => 'thorough_examination_date',
            'تاريخ_الفحص' => 'thorough_examination_date',
            'examination_date' => 'thorough_examination_date',
            'date' => 'thorough_examination_date',

            'next_examination_due_date' => 'next_examination_due_date',
            'تاريخ_الفحص_القادم' => 'next_examination_due_date',
            'due_date' => 'next_examination_due_date',

            'reference_standard' => 'reference_standard',
            'المواصفة_المرجعية' => 'reference_standard',
            'standard' => 'reference_standard',

            'order_no' => 'order_no',
            'أمر_الشغل' => 'order_no',
            'رقم_أمر_الشغل' => 'order_no',

            'tests_carried_out' => 'tests_carried_out',
            'الفحوصات' => 'tests_carried_out',
            'الاختبارات' => 'tests_carried_out',

            'is_safe_to_operate' => 'is_safe_to_operate',
            'صالح_للتشغيل' => 'is_safe_to_operate',
            'safe' => 'is_safe_to_operate',

            'include_checklist' => 'include_checklist',
            'طباعة_الشيك_ليست' => 'include_checklist',
            'شيك_ليست' => 'include_checklist',

            'certificate_number' => 'certificate_number',
            'رقم_الشهادة' => 'certificate_number',
            'cert_no' => 'certificate_number',
        ];

        return $map[$clean] ?? $clean;
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        $value = trim($value);

        // Numeric Excel timestamp check (days since 1899-12-30)
        if (is_numeric($value) && (int) $value > 30000 && (int) $value < 70000) {
            return Carbon::createFromTimestampUTC(((int) $value - 25569) * 86400);
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseBoolean(mixed $value, bool $default = true): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        $val = mb_strtolower(trim((string) $value));
        if (in_array($val, ['1', 'true', 'yes', 'y', 'pass', 'نعم', 'صحيح', 'سليم', 'موافق'])) {
            return true;
        }

        if (in_array($val, ['0', 'false', 'no', 'n', 'fail', 'لا', 'غير صحيح', 'معطل'])) {
            return false;
        }

        return $default;
    }

    private function columnLetterToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }
}
