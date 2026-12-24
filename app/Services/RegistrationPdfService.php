<?php

namespace App\Services;

use App\Models\StudentRegistration;

class RegistrationPdfService
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;
    private const MARGIN_X = 36.0;
    private const CONTENT_WIDTH = 523.28;

    /**
     * Build structured registration data matching the exact 1-page Student Registration Record PDF & View.
     *
     * @return array<string, mixed>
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

        $dob = $registration->date_of_birth?->format('d F Y') ?? 'Not provided';

        $firstName = trim((string) ($registration->first_name ?? ''));
        $lastName = trim((string) ($registration->last_name ?? ''));
        if ($firstName === '' && $lastName === '' && trim((string) $registration->full_name) !== '') {
            $parts = preg_split('/\s+/', trim((string) $registration->full_name), 2) ?: [];
            $firstName = $parts[0] ?? '';
            $lastName = $parts[1] ?? '';
        }
        $studentName = trim($firstName.' '.$lastName) ?: (string) $registration->full_name;

        $heardParts = [];
        if ($registration->heard_about !== null && trim($registration->heard_about) !== '') {
            foreach (explode(',', $registration->heard_about) as $item) {
                $clean = trim($item);
                if ($clean !== '') {
                    $heardParts[] = $clean;
                }
            }
        }
        if ($registration->heard_other !== null && trim($registration->heard_other) !== '') {
            $heardParts[] = trim($registration->heard_other);
        }

        return [
            'student_name' => $studentName,
            'reference_code' => 'KTS-'.$istTime->format('Y').'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT),
            'submission_date' => $istTime->format('d F Y, h:i A').' IST',
            'selected_program' => $registration->course,
            'preferred_training_mode' => $registration->preferred_training_mode ?: 'Not provided',
            'personal' => [
                ['label' => 'First Name', 'value' => $firstName ?: 'Not provided'],
                ['label' => 'Last Name', 'value' => $lastName ?: 'Not provided'],
                ['label' => 'Date of Birth', 'value' => $dob],
                ['label' => 'Primary Mobile', 'value' => $formatPhone($registration->mobile)],
                ['label' => 'WhatsApp Number', 'value' => $formatPhone($registration->whatsapp_number)],
                ['label' => 'Email Address', 'value' => $registration->email],
            ],
            'educational' => [
                ['label' => 'Highest Qualification', 'value' => $registration->qualification ?: 'Not provided'],
                ['label' => 'Specialization / Branch', 'value' => $registration->specialization ?: 'Not provided'],
                ['label' => 'College / University', 'value' => $registration->college ?: 'Not provided'],
                ['label' => 'Passing Year', 'value' => $registration->passing_year ?: 'Not provided'],
                ['label' => 'Current Status', 'value' => $registration->current_status ?: 'Not provided'],
            ],
            'guardian' => [
                'name' => $registration->guardian_name ?: 'Not provided',
                'relationship' => $registration->guardian_relationship ?: 'Not provided',
                'mobile' => $formatPhone($registration->guardian_mobile),
            ],
            'current_address' => [
                ['label' => 'Street Address', 'value' => $registration->current_street_address ?: ($registration->address ?: 'Not provided')],
                ['label' => 'City', 'value' => $registration->current_city ?: ($registration->city ?: 'Not provided')],
                ['label' => 'State', 'value' => $registration->current_state ?: ($registration->state ?: 'Not provided')],
                ['label' => 'Country', 'value' => $registration->current_country ?: 'India'],
                ['label' => 'PIN Code', 'value' => $registration->current_pin_code ?: ($registration->pin_code ?: 'Not provided')],
            ],
            'permanent_address' => [
                ['label' => 'Street Address', 'value' => $registration->permanent_street_address ?: 'Not provided'],
                ['label' => 'City', 'value' => $registration->permanent_city ?: 'Not provided'],
                ['label' => 'State', 'value' => $registration->permanent_state ?: 'Not provided'],
                ['label' => 'Country', 'value' => $registration->permanent_country ?: 'India'],
                ['label' => 'PIN Code', 'value' => $registration->permanent_pin_code ?: 'Not provided'],
            ],
            'heard_about_list' => $heardParts !== [] ? $heardParts : ['Not provided'],
            'reference_name' => $registration->reference_name ?: 'Not provided',
            'reference_mobile' => $formatPhone($registration->reference_mobile),
        ];
    }

    /**
     * Build a clean A4 PDF filename safe for HTTP Content-Disposition and SMTP attachments.
     */
    public function buildFilename(StudentRegistration $registration): string
    {
        $displayName = trim(($registration->first_name ?? '').' '.($registration->last_name ?? '')) ?: (string) $registration->full_name;
        $slugName = preg_replace('/[^A-Za-z0-9]+/', '-', trim($displayName)) ?? 'Student';
        $slugName = trim($slugName, '-') ?: 'Student';

        return 'KtsTechAi-Registration-'.$slugName.'.pdf';
    }

    /**
     * Generate binary PDF 1.4 bytes matching the exact 1-page KtsTechAi Registration Record layout.
     */
    public function renderPdf(StudentRegistration $registration): string
    {
        $data = $this->buildRecordData($registration);
        $stream = '';

        $append = static function (string $cmd) use (&$stream): void {
            $stream .= $cmd."\n";
        };

        $toPdfY = static fn (float $topY): float => self::PAGE_HEIGHT - $topY;

        $drawText = function (float $x, float $topY, string $text, float $size, bool $bold, string $rgb) use ($append, $toPdfY): void {
            $font = $bold ? '/F2' : '/F1';
            $append(sprintf(
                'BT %s %.2f Tf %s rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET',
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

        $drawSectionBar = function (float $x, float $topY, float $w, float $h, string $title) use ($drawRect, $drawText): void {
            $drawRect($x, $topY, $w, $h, '0.024 0.306 0.337', null);
            $drawText($x + 8.0, $topY + 13.5, $title, 9.2, true, '1 1 1');
        };

        // Brand RGB colors
        $tealBar = '0.024 0.306 0.337';
        $borderGray = '0.796 0.835 0.882';
        $inkDark = '0.059 0.090 0.165';
        $inkMuted = '0.200 0.255 0.333';
        $inkGray = '0.392 0.455 0.545';

        // ------------------------------------------------------------------
        // 1. Top Brand Header + Title + Registration ID / Submission Line
        // ------------------------------------------------------------------
        $drawText(self::MARGIN_X + 128.0, 46.0, 'Kts', 21.0, true, '0.008 0.518 0.780');
        $drawText(self::MARGIN_X + 162.0, 46.0, 'TechAi', 21.0, true, '0.086 0.639 0.290');

        $rightHeader = 'CAREER TRANSFORMATION PROGRAM';
        $drawText(self::MARGIN_X + self::CONTENT_WIDTH - $this->approxWidth($rightHeader, 8.8, true), 40.0, $rightHeader, 8.8, true, $tealBar);

        $drawText(self::MARGIN_X, 74.0, 'STUDENT REGISTRATION RECORD', 13.5, true, $inkDark);
        $metaLine = 'Student: '.$data['student_name'].' | ID: '.$data['reference_code'].' | Submission: '.$data['submission_date'];
        $drawText(self::MARGIN_X, 88.0, $metaLine, 7.8, false, $inkGray);
        $drawLine(self::MARGIN_X, 95.0, self::MARGIN_X + self::CONTENT_WIDTH, 95.0, $borderGray, 0.7);

        // ------------------------------------------------------------------
        // 2. PROGRAM / COURSE Band
        // ------------------------------------------------------------------
        $y = 104.0;
        $drawSectionBar(self::MARGIN_X, $y, self::CONTENT_WIDTH, 19.0, 'PROGRAM / COURSE');
        $y += 19.0;

        $progLines = $this->wrapText($data['selected_program'], 165.0, 8.6, false);
        $modeLines = $this->wrapText($data['preferred_training_mode'], 140.0, 8.6, false);
        $bandH = max(count($progLines), count($modeLines), 1) * 11.5 + 10.0;

        $drawRect(self::MARGIN_X, $y, self::CONTENT_WIDTH, $bandH, '1 1 1', $borderGray, 0.6);
        $col1End = self::MARGIN_X + 104.0;
        $col2End = self::MARGIN_X + 282.0;
        $col3End = self::MARGIN_X + 382.0;
        $drawLine($col1End, $y, $col1End, $y + $bandH, $borderGray, 0.55);
        $drawLine($col2End, $y, $col2End, $y + $bandH, $borderGray, 0.55);
        $drawLine($col3End, $y, $col3End, $y + $bandH, $borderGray, 0.55);

        $drawText(self::MARGIN_X + 7.0, $y + 13.5, 'Selected Program', 8.5, true, $inkDark);
        foreach ($progLines as $i => $line) {
            $drawText($col1End + 7.0, $y + 13.5 + ($i * 11.5), $line, 8.5, false, $inkMuted);
        }
        $drawText($col2End + 7.0, $y + 11.5, 'Preferred Training', 8.2, true, $inkDark);
        $drawText($col2End + 7.0, $y + 21.5, 'Mode', 8.2, true, $inkDark);
        foreach ($modeLines as $i => $line) {
            $drawText($col3End + 7.0, $y + 13.5 + ($i * 11.5), $line, 8.5, false, $inkMuted);
        }

        $y += $bandH + 10.0;

        // ------------------------------------------------------------------
        // 3. Section 1 (Personal) & Section 2 (Educational) + Blank Photo Box
        // ------------------------------------------------------------------
        $leftWidth = 398.0;
        $leftLabelW = 148.0;
        $leftValueW = $leftWidth - $leftLabelW;
        $photoBoxX = self::MARGIN_X + $leftWidth + 8.0;
        $photoBoxW = self::CONTENT_WIDTH - $leftWidth - 8.0;
        $photoBoxTop = $y;
        $photoBoxH = 132.0;

        // Blank Physical Photo Box (exact 35 x 45 mm placeholder as requested)
        $drawRect($photoBoxX, $photoBoxTop, $photoBoxW, $photoBoxH, '1 1 1', '0.580 0.639 0.722', 0.8);
        $photoTitle = 'STUDENT PHOTO';
        $drawText(
            $photoBoxX + (($photoBoxW - $this->approxWidth($photoTitle, 8.8, true)) / 2),
            $photoBoxTop + 18.0,
            $photoTitle,
            8.8,
            true,
            $tealBar
        );
        $drawText($photoBoxX + 6.0, $photoBoxTop + $photoBoxH - 5.0, '35 x 45 mm', 7.5, false, $inkGray);

        // Helper for Left Two-Col Rows
        $drawLeftRow = function (string $label, string $value) use (&$y, $leftWidth, $leftLabelW, $leftValueW, $drawRect, $drawLine, $drawText, $borderGray, $inkDark, $inkMuted): void {
            $valLines = $this->wrapText($value, $leftValueW - 14.0, 8.5, false);
            $h = (max(count($valLines), 1) * 11.2) + 8.5;
            $drawRect(self::MARGIN_X, $y, $leftWidth, $h, '1 1 1', $borderGray, 0.55);
            $drawLine(self::MARGIN_X + $leftLabelW, $y, self::MARGIN_X + $leftLabelW, $y + $h, $borderGray, 0.55);
            $drawText(self::MARGIN_X + 7.0, $y + 13.0, $label, 8.4, true, $inkDark);
            foreach ($valLines as $i => $line) {
                $drawText(self::MARGIN_X + $leftLabelW + 7.0, $y + 13.0 + ($i * 11.2), $line, 8.4, false, $inkMuted);
            }
            $y += $h;
        };

        $drawSectionBar(self::MARGIN_X, $y, $leftWidth, 19.0, '1. PERSONAL INFORMATION');
        $y += 19.0;
        foreach ($data['personal'] as $row) {
            $drawLeftRow($row['label'], $row['value']);
        }

        $y += 2.0;
        $drawSectionBar(self::MARGIN_X, $y, $leftWidth, 19.0, '2. EDUCATIONAL DETAILS');
        $y += 19.0;
        foreach ($data['educational'] as $row) {
            $drawLeftRow($row['label'], $row['value']);
        }

        $y = max($y, $photoBoxTop + $photoBoxH) + 10.0;

        // ------------------------------------------------------------------
        // 4. Section 3: PARENT / GUARDIAN DETAILS
        // ------------------------------------------------------------------
        $drawSectionBar(self::MARGIN_X, $y, self::CONTENT_WIDTH, 19.0, '3. PARENT / GUARDIAN DETAILS');
        $y += 19.0;

        $gNameLines = $this->wrapText($data['guardian']['name'], 128.0, 8.3, false);
        $gH = max(count($gNameLines), 1) * 11.5 + 10.0;
        $gH = max($gH, 24.0);
        $drawRect(self::MARGIN_X, $y, self::CONTENT_WIDTH, $gH, '1 1 1', $borderGray, 0.55);

        $gC1 = self::MARGIN_X + 76.0;
        $gC2 = self::MARGIN_X + 216.0;
        $gC3 = self::MARGIN_X + 278.0;
        $gC4 = self::MARGIN_X + 350.0;
        $gC5 = self::MARGIN_X + 412.0;
        $drawLine($gC1, $y, $gC1, $y + $gH, $borderGray, 0.55);
        $drawLine($gC2, $y, $gC2, $y + $gH, $borderGray, 0.55);
        $drawLine($gC3, $y, $gC3, $y + $gH, $borderGray, 0.55);
        $drawLine($gC4, $y, $gC4, $y + $gH, $borderGray, 0.55);
        $drawLine($gC5, $y, $gC5, $y + $gH, $borderGray, 0.55);

        $drawText(self::MARGIN_X + 6.0, $y + 11.0, 'Guardian', 8.0, true, $inkDark);
        $drawText(self::MARGIN_X + 6.0, $y + 20.5, 'Name', 8.0, true, $inkDark);
        foreach ($gNameLines as $i => $line) {
            $drawText($gC1 + 6.0, $y + 14.5 + ($i * 11.5), $line, 8.3, false, $inkMuted);
        }
        $drawText($gC2 + 6.0, $y + 14.5, 'Relationship', 8.0, true, $inkDark);
        $drawText($gC3 + 6.0, $y + 14.5, $data['guardian']['relationship'], 8.3, false, $inkMuted);
        $drawText($gC4 + 6.0, $y + 14.5, 'Contact No.', 8.0, true, $inkDark);
        $drawText($gC5 + 6.0, $y + 14.5, $data['guardian']['mobile'], 8.3, false, $inkMuted);

        $y += $gH + 10.0;

        // ------------------------------------------------------------------
        // 5. Section 4: ADDRESS DETAILS (Side-by-side Current & Permanent)
        // ------------------------------------------------------------------
        $drawSectionBar(self::MARGIN_X, $y, self::CONTENT_WIDTH, 19.0, '4. ADDRESS DETAILS');
        $y += 23.0;

        $addrGap = 8.0;
        $addrW = (self::CONTENT_WIDTH - $addrGap) / 2.0;
        $currX = self::MARGIN_X;
        $permX = self::MARGIN_X + $addrW + $addrGap;

        $drawSectionBar($currX, $y, $addrW, 18.0, 'CURRENT ADDRESS');
        $drawSectionBar($permX, $y, $addrW, 18.0, 'PERMANENT ADDRESS');
        $y += 18.0;

        $currRows = $data['current_address'];
        $permRows = $data['permanent_address'];

        for ($r = 0; $r < count($currRows); $r++) {
            $cLabel = $currRows[$r]['label'];
            $cVal = $currRows[$r]['value'];
            $pLabel = $permRows[$r]['label'];
            $pVal = $permRows[$r]['value'];

            $cLines = $this->wrapText($cLabel.'  '.$cVal, $addrW - 14.0, 8.3, false);
            $pLines = $this->wrapText($pLabel.'  '.$pVal, $addrW - 14.0, 8.3, false);
            $rowH = max(count($cLines), count($pLines), 1) * 11.0 + 7.5;

            $drawRect($currX, $y, $addrW, $rowH, '1 1 1', $borderGray, 0.55);
            $drawRect($permX, $y, $addrW, $rowH, '1 1 1', $borderGray, 0.55);

            // Render first line with bold label + regular value, continuation lines nicely aligned
            $cLabelW = $this->approxWidth($cLabel.' ', 8.3, true);
            $cFirst = $this->wrapText($cVal, $addrW - 14.0 - $cLabelW, 8.3, false);
            $drawText($currX + 7.0, $y + 12.2, $cLabel, 8.3, true, $inkDark);
            $drawText($currX + 7.0 + $cLabelW, $y + 12.2, $cFirst[0] ?? '', 8.3, false, $inkMuted);
            for ($k = 1; $k < count($cFirst); $k++) {
                $drawText($currX + 7.0, $y + 12.2 + ($k * 10.8), $cFirst[$k], 8.3, false, $inkMuted);
            }

            $pLabelW = $this->approxWidth($pLabel.' ', 8.3, true);
            $pFirst = $this->wrapText($pVal, $addrW - 14.0 - $pLabelW, 8.3, false);
            $drawText($permX + 7.0, $y + 12.2, $pLabel, 8.3, true, $inkDark);
            $drawText($permX + 7.0 + $pLabelW, $y + 12.2, $pFirst[0] ?? '', 8.3, false, $inkMuted);
            for ($k = 1; $k < count($pFirst); $k++) {
                $drawText($permX + 7.0, $y + 12.2 + ($k * 10.8), $pFirst[$k], 8.3, false, $inkMuted);
            }

            // Recompute actual row height if continuation lines pushed height
            $neededH = max(count($cFirst), count($pFirst), 1) * 10.8 + 8.0;
            if ($neededH > $rowH) {
                $drawRect($currX, $y, $addrW, $neededH, null, $borderGray, 0.55);
                $drawRect($permX, $y, $addrW, $neededH, null, $borderGray, 0.55);
                $rowH = $neededH;
            }

            $y += $rowH;
        }

        $y += 10.0;

        // ------------------------------------------------------------------
        // 6. Section 5: REFERENCE DETAILS
        // ------------------------------------------------------------------
        $drawSectionBar(self::MARGIN_X, $y, self::CONTENT_WIDTH, 19.0, '5. REFERENCE DETAILS');
        $y += 19.0;

        $refLeftW = 276.0;
        $refRightX = self::MARGIN_X + $refLeftW;
        $refRightW = self::CONTENT_WIDTH - $refLeftW;
        $refRightLabelW = 98.0;

        $heardJoined = implode('  |  ', $data['heard_about_list']);
        $heardLines = $this->wrapText($heardJoined, $refLeftW - 16.0, 8.2, false);
        $refBlockH = max(44.0, (count($heardLines) * 11.2) + 24.0);
        $subRowH = $refBlockH / 2.0;

        $drawRect(self::MARGIN_X, $y, $refLeftW, $refBlockH, '1 1 1', $borderGray, 0.55);
        $drawText(self::MARGIN_X + 8.0, $y + 13.5, 'How Did You Hear About Us?', 8.3, true, $inkDark);
        foreach ($heardLines as $i => $line) {
            $drawText(self::MARGIN_X + 8.0, $y + 27.5 + ($i * 11.2), $line, 8.2, false, $inkMuted);
        }

        // Right 2 stacked rows
        $drawRect($refRightX, $y, $refRightW, $subRowH, '1 1 1', $borderGray, 0.55);
        $drawLine($refRightX + $refRightLabelW, $y, $refRightX + $refRightLabelW, $y + $subRowH, $borderGray, 0.55);
        $drawText($refRightX + 7.0, $y + ($subRowH / 2.0) + 3.0, 'Reference Name', 8.3, true, $inkDark);
        $drawText($refRightX + $refRightLabelW + 7.0, $y + ($subRowH / 2.0) + 3.0, $data['reference_name'], 8.3, false, $inkMuted);

        $y2 = $y + $subRowH;
        $drawRect($refRightX, $y2, $refRightW, $subRowH, '1 1 1', $borderGray, 0.55);
        $drawLine($refRightX + $refRightLabelW, $y2, $refRightX + $refRightLabelW, $y2 + $subRowH, $borderGray, 0.55);
        $drawText($refRightX + 7.0, $y2 + ($subRowH / 2.0) + 3.0, 'Reference Mobile', 8.3, true, $inkDark);
        $drawText($refRightX + $refRightLabelW + 7.0, $y2 + ($subRowH / 2.0) + 3.0, $data['reference_mobile'], 8.3, false, $inkMuted);

        // ------------------------------------------------------------------
        // 7. Page Footer (Page 1 of 1)
        // ------------------------------------------------------------------
        $footerLineY = 794.0;
        $footerTextY = 810.0;
        $drawLine(self::MARGIN_X, $footerLineY, self::MARGIN_X + self::CONTENT_WIDTH, $footerLineY, $borderGray, 0.6);
        $drawText(self::MARGIN_X, $footerTextY, 'KtsTechAi | Career Transformation Program', 8.0, false, $inkGray);
        $rightFooter = 'Confidential Student Record | Page 1 of 1';
        $drawText(
            self::MARGIN_X + self::CONTENT_WIDTH - $this->approxWidth($rightFooter, 8.0, false),
            $footerTextY,
            $rightFooter,
            8.0,
            false,
            $inkGray
        );

        return $this->assemblePdfDocument([$stream]);
    }

    /**
     * @param  list<string>  $pageStreams
     */
    private function assemblePdfDocument(array $pageStreams): string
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

        $pageObjIds = [];
        foreach ($pageStreams as $stream) {
            $contentId = $reserve();
            $pageId = $reserve();
            $pageObjIds[] = $pageId;

            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n".$stream."endstream";
            $objects[$pageId] = "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 ".sprintf('%.2f %.2f', self::PAGE_WIDTH, self::PAGE_HEIGHT)."] /Resources << /Font << /F1 {$fontRegularId} 0 R /F2 {$fontBoldId} 0 R >> >> /Contents {$contentId} 0 R >>";
        }

        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";
        $kids = implode(' ', array_map(static fn (int $id): string => $id.' 0 R', $pageObjIds));
        $objects[$pagesId] = "<< /Type /Pages /Kids [{$kids}] /Count ".count($pageObjIds).' >>';
        $objects[$fontRegularId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[$fontBoldId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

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

            if ($this->approxWidth($word, $fontSize, $bold) > $maxWidth) {
                $chunk = '';
                foreach (mb_str_split($word) as $ch) {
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

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], (string) $clean);
    }
}
