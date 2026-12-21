<?php

namespace App\Services;

use App\Models\StudentRegistration;
use Illuminate\Support\Facades\Storage;

class RegistrationPdfService
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;
    private const MARGIN_X = 36.0;
    private const CONTENT_WIDTH = 523.28;
    private const LABEL_COL_WIDTH = 165.0;
    private const VALUE_COL_WIDTH = 358.28;
    private const BOTTOM_LIMIT = 782.0;

    /**
     * Build structured registration metadata & sections shared by HTML view and PDF export.
     *
     * @return array{
     *     reference_code: string,
     *     submission_date: string,
     *     selected_program: string,
     *     has_photo: bool,
     *     sections: list<array{title: string, rows: list<array{label: string, value: string}>}>
     * }
     */
    public function buildRecordData(StudentRegistration $registration): array
    {
        $created = $registration->created_at ?? now();
        $istTime = $created->copy()->timezone('Asia/Kolkata');

        $formatPhone = static function (?string $number): string {
            if ($number === null || $number === '') {
                return 'Not provided';
            }

            return str_starts_with($number, '+') ? $number : '+91 '.$number;
        };

        $graduationQual = $registration->graduation_qualification ?: ($registration->qualification ?: 'Not specified');
        $graduationYear = $registration->graduation_passout_year ?: ($registration->passing_year ?: 'Not specified');

        $hasPhoto = $registration->photo_path !== null
            && $registration->photo_path !== ''
            && Storage::disk('local')->exists($registration->photo_path);

        $heardAbout = trim(($registration->heard_about ?: 'Not provided').($registration->heard_other ? ' ('.$registration->heard_other.')' : ''));

        $sections = [
            [
                'title' => '1. Personal Information',
                'rows' => [
                    ['label' => 'Full Name', 'value' => $registration->full_name],
                    ['label' => 'Date of Birth', 'value' => $registration->date_of_birth?->format('d F Y') ?? 'Not provided'],
                    ['label' => 'Primary Mobile Number', 'value' => $formatPhone($registration->mobile)],
                    ['label' => 'WhatsApp Number', 'value' => $formatPhone($registration->whatsapp_number)],
                    ['label' => 'Secondary Mobile Number', 'value' => $formatPhone($registration->secondary_mobile)],
                    ['label' => 'Primary Email Address', 'value' => $registration->email],
                    ['label' => 'Secondary Email Address', 'value' => $registration->secondary_email ?: 'Not provided'],
                ],
            ],
            [
                'title' => '2. Educational Details',
                'rows' => [
                    ['label' => 'Graduation Qualification', 'value' => $graduationQual],
                    ['label' => 'Graduation Passing Year', 'value' => $graduationYear],
                    ['label' => "Master's Qualification", 'value' => $registration->masters_qualification ?: 'Not applicable'],
                    ['label' => "Master's Passing Year", 'value' => $registration->masters_passout_year ?: 'Not applicable'],
                ],
            ],
            [
                'title' => '3. Parent / Guardian Details',
                'rows' => [
                    ['label' => 'Father Name', 'value' => $registration->father_name ?: 'Not provided'],
                    ['label' => 'Guardian Name', 'value' => $registration->guardian_name ?: 'Not applicable'],
                    ['label' => 'Contact Number', 'value' => $formatPhone($registration->guardian_mobile)],
                    ['label' => 'Relationship', 'value' => $registration->guardian_relationship ?: 'Not specified'],
                ],
            ],
            [
                'title' => '4. Current Address',
                'rows' => [
                    ['label' => 'Street Address', 'value' => $registration->current_street_address ?: ($registration->address ?: 'Not provided')],
                    ['label' => 'City', 'value' => $registration->current_city ?: ($registration->city ?: 'Not provided')],
                    ['label' => 'State', 'value' => $registration->current_state ?: ($registration->state ?: 'Not provided')],
                    ['label' => 'Country', 'value' => $registration->current_country ?: 'India'],
                    ['label' => 'PIN Code', 'value' => $registration->current_pin_code ?: ($registration->pin_code ?: 'Not provided')],
                ],
            ],
            [
                'title' => '5. Permanent Address',
                'rows' => [
                    ['label' => 'Street Address', 'value' => $registration->permanent_street_address ?: 'Not provided'],
                    ['label' => 'City', 'value' => $registration->permanent_city ?: 'Not provided'],
                    ['label' => 'State', 'value' => $registration->permanent_state ?: 'Not provided'],
                    ['label' => 'Country', 'value' => $registration->permanent_country ?: 'India'],
                    ['label' => 'PIN Code', 'value' => $registration->permanent_pin_code ?: 'Not provided'],
                ],
            ],
            [
                'title' => '6. Reference Information',
                'rows' => [
                    ['label' => 'How Did You Hear About Us?', 'value' => $heardAbout],
                    ['label' => 'Reference / Old Candidate Details', 'value' => $registration->reference_contact ?: 'Not provided'],
                    ['label' => 'Student Photo', 'value' => $hasPhoto ? 'Uploaded by student' : 'Not uploaded'],
                    ['label' => 'Declaration', 'value' => 'Student confirmed that the information submitted is accurate.'],
                ],
            ],
        ];

        return [
            'reference_code' => 'KTS-'.$istTime->format('Y').'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT),
            'submission_date' => $istTime->format('d F Y, h:i A').' IST',
            'selected_program' => $registration->course,
            'has_photo' => $hasPhoto,
            'sections' => $sections,
        ];
    }

    /**
     * Build a clean A4 PDF filename safe for HTTP Content-Disposition and SMTP attachments.
     */
    public function buildFilename(StudentRegistration $registration): string
    {
        $slugName = preg_replace('/[^A-Za-z0-9]+/', '-', trim($registration->full_name)) ?? 'Student';
        $slugName = trim($slugName, '-') ?: 'Student';

        return 'KtsTechAi-Registration-'.$slugName.'.pdf';
    }

    /**
     * Generate binary PDF 1.4 bytes matching the official KtsTechAi Registration Record layout.
     */
    public function renderPdf(StudentRegistration $registration): string
    {
        $data = $this->buildRecordData($registration);
        $jpegPhoto = $this->loadJpegPhoto($registration->photo_path);

        $pages = [''];
        $pageIdx = 0;
        $y = 32.0;

        $append = static function (string $cmd) use (&$pages, &$pageIdx): void {
            $pages[$pageIdx] .= $cmd."\n";
        };

        $toPdfY = static fn (float $topY): float => self::PAGE_HEIGHT - $topY;

        $drawText = function (float $x, float $topY, string $text, float $size, bool $bold, string $rgb) use ($append, $toPdfY): void {
            $font = $bold ? '/F2' : '/F1';
            $append(sprintf(
                "BT %s %.2f Tf %s rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET",
                $font,
                $size,
                $rgb,
                $x,
                $toPdfY($topY),
                $this->escapePdfText($text)
            ));
        };

        $drawRect = function (float $x, float $topY, float $w, float $h, ?string $fillRgb, ?string $strokeRgb, float $lineWidth = 0.6) use ($append, $toPdfY): void {
            $bottomY = $toPdfY($topY + $h);
            $append('q');
            if ($fillRgb !== null) {
                $append($fillRgb.' rg');
            }
            if ($strokeRgb !== null) {
                $append(sprintf('%.2f w %s RG', $lineWidth, $strokeRgb));
            }
            $op = ($fillRgb !== null && $strokeRgb !== null) ? 'B' : ($fillRgb !== null ? 'f' : 'S');
            $append(sprintf('%.2f %.2f %.2f %.2f re %s', $x, $bottomY, $w, $h, $op));
            $append('Q');
        };

        $drawLine = function (float $x1, float $topY1, float $x2, float $topY2, string $strokeRgb, float $lineWidth = 0.6) use ($append, $toPdfY): void {
            $append(sprintf(
                'q %.2f w %s RG %.2f %.2f m %.2f %.2f l S Q',
                $lineWidth,
                $strokeRgb,
                $x1,
                $toPdfY($topY1),
                $x2,
                $toPdfY($topY2)
            ));
        };

        $newPage = function () use (&$pages, &$pageIdx, &$y): void {
            $pages[] = '';
            $pageIdx++;
            $y = 38.0;
        };

        // Top Brand Header on Page 1
        $drawText(self::MARGIN_X, 54.0, 'Kts', 22.0, true, '0.008 0.518 0.780');
        $drawText(self::MARGIN_X + 35.5, 54.0, 'TechAi', 22.0, true, '0.086 0.639 0.290');

        $rightTitle = 'CAREER TRANSFORMATION PROGRAM';
        $rightSub = 'Student Registration Record';
        $drawText(self::MARGIN_X + self::CONTENT_WIDTH - $this->approxWidth($rightTitle, 9.2, true), 44.0, $rightTitle, 9.2, true, '0.118 0.161 0.231');
        $drawText(self::MARGIN_X + self::CONTENT_WIDTH - $this->approxWidth($rightSub, 8.6, false), 56.5, $rightSub, 8.6, false, '0.278 0.333 0.412');

        $drawLine(self::MARGIN_X, 65.0, self::MARGIN_X + self::CONTENT_WIDTH, 65.0, '0.031 0.365 0.400', 1.8);

        // Dark Teal Banner
        $y = 75.0;
        $drawRect(self::MARGIN_X, $y, self::CONTENT_WIDTH, 26.0, '0.024 0.306 0.337', null);
        $drawText(self::MARGIN_X + 12.0, $y + 17.5, 'STUDENT REGISTRATION DETAILS', 12.5, true, '1 1 1');
        $y += 32.0;

        // Helper to draw a bordered label/value table row with automatic wrapping & pagination
        $drawDataRow = function (string $label, string $value) use (&$y, $drawRect, $drawLine, $drawText, $newPage): void {
            $labelLines = $this->wrapText($label, self::LABEL_COL_WIDTH - 16.0, 9.0, true);
            $valueLines = $this->wrapText($value, self::VALUE_COL_WIDTH - 16.0, 9.0, false);
            $maxLines = max(count($labelLines), count($valueLines), 1);
            $rowHeight = ($maxLines * 12.5) + 10.0;

            if ($y + $rowHeight > self::BOTTOM_LIMIT) {
                $newPage();
            }

            $drawRect(self::MARGIN_X, $y, self::CONTENT_WIDTH, $rowHeight, '1 1 1', '0.796 0.835 0.882', 0.55);
            $drawLine(self::MARGIN_X + self::LABEL_COL_WIDTH, $y, self::MARGIN_X + self::LABEL_COL_WIDTH, $y + $rowHeight, '0.796 0.835 0.882', 0.55);

            foreach ($labelLines as $idx => $line) {
                $drawText(self::MARGIN_X + 8.0, $y + 14.5 + ($idx * 12.5), $line, 9.0, true, '0.059 0.090 0.165');
            }
            foreach ($valueLines as $idx => $line) {
                $drawText(self::MARGIN_X + self::LABEL_COL_WIDTH + 8.0, $y + 14.5 + ($idx * 12.5), $line, 9.0, false, '0.200 0.255 0.333');
            }

            $y += $rowHeight;
        };

        // Top Summary Rows
        $drawDataRow('Registration ID', $data['reference_code']);
        $drawDataRow('Submission Date', $data['submission_date']);
        $drawDataRow('Selected Program', $data['selected_program']);

        // All 6 Form Sections
        foreach ($data['sections'] as $section) {
            // Keep section heading with at least its first row
            if ($y + 46.0 > self::BOTTOM_LIMIT) {
                $newPage();
            }

            $drawRect(self::MARGIN_X, $y, self::CONTENT_WIDTH, 22.0, '0.902 0.969 0.969', '0.796 0.835 0.882', 0.6);
            $drawText(self::MARGIN_X + 8.0, $y + 14.8, $section['title'], 10.2, true, '0.024 0.306 0.337');
            $y += 22.0;

            foreach ($section['rows'] as $row) {
                $drawDataRow($row['label'], $row['value']);
            }
        }

        // Optional Embedded JPEG Student Photo Block
        if ($jpegPhoto !== null) {
            $imgH = 88.0;
            $imgW = ($jpegPhoto['width'] / max(1, $jpegPhoto['height'])) * $imgH;
            if ($imgW > 110.0) {
                $imgW = 110.0;
                $imgH = ($jpegPhoto['height'] / max(1, $jpegPhoto['width'])) * $imgW;
            }
            if ($y + $imgH + 34.0 > self::BOTTOM_LIMIT) {
                $newPage();
            }
            $y += 12.0;
            $drawText(self::MARGIN_X, $y + 10.0, 'Student Photo:', 9.2, true, '0.024 0.306 0.337');
            $imgTop = $y + 16.0;
            $append(sprintf(
                'q %.2f 0 0 %.2f %.2f %.2f cm /Im1 Do Q',
                $imgW,
                $imgH,
                self::MARGIN_X,
                $toPdfY($imgTop + $imgH)
            ));
            $drawRect(self::MARGIN_X, $imgTop, $imgW, $imgH, null, '0.796 0.835 0.882', 0.6);
        }

        // Add uniform Page 1 / Page 2 footers to every page
        $totalPages = count($pages);
        for ($i = 0; $i < $totalPages; $i++) {
            $footerLineY = 804.0;
            $footerTextY = 818.0;
            $pages[$i] .= sprintf(
                "q 0.50 w 0.796 0.835 0.882 RG %.2f %.2f m %.2f %.2f l S Q\n",
                self::MARGIN_X,
                $toPdfY($footerLineY),
                self::MARGIN_X + self::CONTENT_WIDTH,
                $toPdfY($footerLineY)
            );
            $leftFooter = 'KtsTechAi | Career Transformation Program';
            $rightFooter = 'Page '.($i + 1);
            $pages[$i] .= sprintf(
                "BT /F1 8.00 Tf 0.392 0.455 0.545 rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
                self::MARGIN_X,
                $toPdfY($footerTextY),
                $this->escapePdfText($leftFooter)
            );
            $pages[$i] .= sprintf(
                "BT /F1 8.00 Tf 0.392 0.455 0.545 rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
                self::MARGIN_X + self::CONTENT_WIDTH - $this->approxWidth($rightFooter, 8.0, false),
                $toPdfY($footerTextY),
                $this->escapePdfText($rightFooter)
            );
        }

        return $this->assemblePdfDocument($pages, $jpegPhoto);
    }

    /**
     * @param  list<string>  $pageStreams
     * @param  array{data: string, width: int, height: int, colorSpace: string}|null  $jpegPhoto
     */
    private function assemblePdfDocument(array $pageStreams, ?array $jpegPhoto): string
    {
        $objects = [];
        $nextId = 1;

        $reserve = static function () use (&$nextId): int {
            return $nextId++;
        };

        $catalogId = $reserve();
        $pagesId = $reserve();
        $fontRegularId = $reserve();
        $fontBoldId = $reserve();
        $imageObjId = $jpegPhoto !== null ? $reserve() : null;

        $pageObjIds = [];
        foreach ($pageStreams as $stream) {
            $contentId = $reserve();
            $pageId = $reserve();
            $pageObjIds[] = $pageId;

            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n".$stream."endstream";

            $xObjectDict = $imageObjId !== null ? " /XObject << /Im1 {$imageObjId} 0 R >>" : '';
            $objects[$pageId] = "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 ".sprintf('%.2f %.2f', self::PAGE_WIDTH, self::PAGE_HEIGHT)."] /Resources << /Font << /F1 {$fontRegularId} 0 R /F2 {$fontBoldId} 0 R >>{$xObjectDict} >> /Contents {$contentId} 0 R >>";
        }

        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";
        $kids = implode(' ', array_map(static fn (int $id): string => $id.' 0 R', $pageObjIds));
        $objects[$pagesId] = "<< /Type /Pages /Kids [{$kids}] /Count ".count($pageObjIds).' >>';
        $objects[$fontRegularId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[$fontBoldId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        if ($imageObjId !== null && $jpegPhoto !== null) {
            $raw = $jpegPhoto['data'];
            $objects[$imageObjId] = "<< /Type /XObject /Subtype /Image /Width {$jpegPhoto['width']} /Height {$jpegPhoto['height']} /ColorSpace /{$jpegPhoto['colorSpace']} /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($raw)." >>\nstream\n{$raw}\nendstream";
        }

        ksort($objects);
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($id = 1; $id < $count; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root {$catalogId} 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    /**
     * @return array{data: string, width: int, height: int, colorSpace: string}|null
     */
    private function loadJpegPhoto(?string $photoPath): ?array
    {
        if ($photoPath === null || $photoPath === '' || ! Storage::disk('local')->exists($photoPath)) {
            return null;
        }

        $fullPath = Storage::disk('local')->path($photoPath);
        $info = @getimagesize($fullPath);
        if ($info === false || $info[2] !== IMAGETYPE_JPEG) {
            return null;
        }

        $bytes = @file_get_contents($fullPath);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        $channels = $info['channels'] ?? 3;
        $colorSpace = match ($channels) {
            1 => 'DeviceGray',
            4 => 'DeviceCMYK',
            default => 'DeviceRGB',
        };

        return [
            'data' => $bytes,
            'width' => (int) $info[0],
            'height' => (int) $info[1],
            'colorSpace' => $colorSpace,
        ];
    }

    /**
     * @return list<string>
     */
    private function wrapText(string $text, float $maxWidth, float $fontSize, bool $bold): array
    {
        $normalized = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        if ($normalized === '') {
            return [''];
        }

        $words = explode(' ', $normalized);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;
            if ($this->approxWidth($candidate, $fontSize, $bold) <= $maxWidth) {
                $current = $candidate;
                continue;
            }

            if ($current !== '') {
                $lines[] = $current;
                $current = '';
            }

            // Hard-wrap single unbroken token (e.g. very long email or URL)
            if ($this->approxWidth($word, $fontSize, $bold) > $maxWidth) {
                $chunk = '';
                $chars = mb_str_split($word);
                foreach ($chars as $ch) {
                    if ($this->approxWidth($chunk.$ch, $fontSize, $bold) > $maxWidth && $chunk !== '') {
                        $lines[] = $chunk;
                        $chunk = $ch;
                    } else {
                        $chunk .= $ch;
                    }
                }
                $current = $chunk;
            } else {
                $current = $word;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function approxWidth(string $text, float $fontSize, bool $bold): float
    {
        $factor = $bold ? 0.57 : 0.53;

        return mb_strlen($text) * $fontSize * $factor;
    }

    private function escapePdfText(string $text): string
    {
        $winAnsi = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $clean = $winAnsi !== false ? $winAnsi : preg_replace('/[^\x20-\x7E]/', '?', $text);
        $clean = str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], (string) $clean);

        return $clean;
    }
}
