<?php

namespace App\Services;

use Illuminate\Contracts\Session\Session;

class CaptchaService
{
    private const SESSION_HASH_KEY = 'kts_captcha.hash';
    private const SESSION_EXPIRES_KEY = 'kts_captcha.expires_at';
    private const CHARSET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
    private const LENGTH = 5;
    private const TTL_SECONDS = 600;

    /**
     * Generate a cryptographically random CAPTCHA code, store its HMAC hash in session,
     * and return the plaintext code only for immediate image rendering.
     */
    public function generate(Session $session): string
    {
        $maxIndex = strlen(self::CHARSET) - 1;
        $code = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $code .= self::CHARSET[random_int(0, $maxIndex)];
        }

        $session->put(self::SESSION_HASH_KEY, $this->hashCode($code));
        $session->put(self::SESSION_EXPIRES_KEY, time() + self::TTL_SECONDS);

        return $code;
    }

    /**
     * Verify user input against the session-bound HMAC hash and immediately consume it
     * (single-use anti-replay protection).
     */
    public function verify(Session $session, string $input): bool
    {
        $storedHash = $session->get(self::SESSION_HASH_KEY);
        $expiresAt = (int) $session->get(self::SESSION_EXPIRES_KEY, 0);

        // Always invalidate after a verification attempt to block brute-force / replay
        $session->forget([self::SESSION_HASH_KEY, self::SESSION_EXPIRES_KEY]);

        if (! is_string($storedHash) || $storedHash === '' || $expiresAt < time()) {
            return false;
        }

        $normalized = strtoupper(preg_replace('/\s+/', '', trim($input)) ?? '');
        if (strlen($normalized) !== self::LENGTH) {
            return false;
        }

        return hash_equals($storedHash, $this->hashCode($normalized));
    }

    /**
     * Render a clean SVG CAPTCHA image with subtle interference waves and per-character jitter.
     */
    public function renderSvg(string $code): string
    {
        $width = 166;
        $height = 46;

        $waves = '';
        for ($i = 0; $i < 4; $i++) {
            $y1 = random_int(6, $height - 6);
            $y2 = random_int(6, $height - 6);
            $cy1 = random_int(2, $height - 2);
            $cy2 = random_int(2, $height - 2);
            $stroke = $i % 2 === 0 ? '#93C5FD' : '#60A5FA';
            $opacity = $i % 2 === 0 ? '0.65' : '0.45';
            $waves .= sprintf(
                '<path d="M 0 %d C 55 %d, 110 %d, %d %d" fill="none" stroke="%s" stroke-width="1.3" opacity="%s"/>',
                $y1,
                $cy1,
                $cy2,
                $width,
                $y2,
                $stroke,
                $opacity
            );
        }

        $dots = '';
        for ($i = 0; $i < 22; $i++) {
            $cx = random_int(4, $width - 4);
            $cy = random_int(4, $height - 4);
            $r = random_int(10, 18) / 10;
            $fill = $i % 3 === 0 ? '#3B82F6' : '#94A3B8';
            $dots .= sprintf('<circle cx="%d" cy="%d" r="%.1f" fill="%s" opacity="0.35"/>', $cx, $cy, $r, $fill);
        }

        $chars = '';
        $startX = 20;
        $stepX = 29;
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $ch = htmlspecialchars($code[$i], ENT_QUOTES | ENT_XML1, 'UTF-8');
            $x = $startX + ($i * $stepX) + random_int(-2, 2);
            $y = 31 + random_int(-3, 3);
            $angle = random_int(-14, 14);
            $color = $i % 2 === 0 ? '#041B3E' : '#0B2D64';
            $chars .= sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="ui-monospace, Consolas, Courier New, monospace" font-size="22" font-weight="800" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $color,
                $angle,
                $x + 6,
                $y - 8,
                $ch
            );
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}" role="img" aria-label="Security Captcha">
  <defs>
    <linearGradient id="capBg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#DBEAFE"/>
      <stop offset="100%" stop-color="#EBF5FF"/>
    </linearGradient>
  </defs>
  <rect width="{$width}" height="{$height}" rx="8" fill="url(#capBg)" stroke="#BFDBFE" stroke-width="1"/>
  {$waves}
  {$dots}
  {$chars}
</svg>
SVG;
    }

    private function hashCode(string $code): string
    {
        return hash_hmac('sha256', strtoupper($code), (string) config('app.key'));
    }
}
