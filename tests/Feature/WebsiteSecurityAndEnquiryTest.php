<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Services\CaptchaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WebsiteSecurityAndEnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_load_with_security_headers(): void
    {
        $routes = ['/', '/about', '/trainings', '/services', '/contact', '/privacy-policy', '/terms-and-conditions', '/disclaimer'];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
            $response->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');

            $csp = (string) $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("default-src 'self'", $csp);
            $this->assertStringContainsString("script-src 'self'", $csp);
            $this->assertStringNotContainsString('unsafe-inline', $csp);
            $this->assertStringNotContainsString('unsafe-eval', $csp);
        }
    }

    public function test_homepage_contains_required_assets_and_3_second_modal_config(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-auto-enquiry="1"', false);
        $response->assertSee('data-enquiry-delay="3000"', false);
        $response->assertSee('kts-trust-marquee-track', false);
        $response->assertSee('css/app.css?v=', false);
        $response->assertSee('js/app.js?v=', false);
        $response->assertSee('favicon.ico', false);
        $response->assertSee('Our Learning Advantage', false);
        $response->assertSee('KtsTechAi', false);
        $response->assertSee('images/enquiry-side.jpg', false);
        $response->assertSee('Get Training &amp; Career Guidance', false);
        $response->assertSee('Build a Future-Ready Career', false);
        $response->assertSee('+91 70489 93705', false);
        $response->assertDontSee('98765 43210', false);
        $response->assertDontSee('id="modal_email"', false);
        $response->assertDontSee('kts-course-options', false);

        $aboutResponse = $this->get('/about');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('+91 70489 93705', false);
        $aboutResponse->assertDontSee('98765 43210', false);
        $aboutResponse->assertDontSee('kts-logo.png', false);

        $contactResponse = $this->get('/contact');
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('data-auto-enquiry="0"', false);
        $contactResponse->assertSee('+91 70489 93705', false);
        $contactResponse->assertDontSee('98765 43210', false);
        $contactResponse->assertDontSee('kts-logo.png', false);
        $contactResponse->assertDontSee('kts-course-options', false);
        $contactResponse->assertSee('id="contact_email"', false);
        $contactResponse->assertSee('id="contact_message"', false);
    }

    public function test_captcha_endpoint_returns_non_cacheable_svg_and_stores_hmac_hash(): void
    {
        $response = $this->get('/captcha/image');

        $response->assertStatus(200);
        $this->assertStringStartsWith('image/svg+xml', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $hash = session('kts_captcha.hash');
        $this->assertIsString($hash);
        $this->assertSame(64, strlen($hash)); // SHA-256 hex digest, never plaintext
    }

    public function test_enquiry_submission_requires_valid_captcha_and_is_single_use(): void
    {
        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();
        $code = $captchaService->generate($session);

        // Wrong captcha attempt must fail and burn the session captcha
        $badResponse = $this->withSession($session->all())->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'mobile' => '9876543210',
            'course' => 'Data Science with AI',
            'source' => 'popup_modal',
            'captcha' => 'ZZZZZ',
            'website' => '',
        ]);

        $badResponse->assertStatus(422)
            ->assertJsonPath('refresh_captcha', true)
            ->assertJsonValidationErrors(['captcha']);

        // Reusing the previously generated real code must now fail because the bad attempt burned it
        $replayOldCode = $this->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'mobile' => '9876543210',
            'course' => 'Data Science with AI',
            'source' => 'popup_modal',
            'captcha' => $code,
            'website' => '',
        ]);
        $replayOldCode->assertStatus(422)->assertJsonValidationErrors(['captcha']);

        // Generate fresh code, submit validly, verify DB persistence & mass-assignment safety
        $freshCode = $captchaService->generate($session);
        $okResponse = $this->withSession($session->all())->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'mobile' => '98765 43210',
            'course' => '<b>PHP & Laravel Development</b>',
            'source' => 'popup_modal',
            'status' => 'hacked_status',
            'ip_address' => '1.1.1.1',
            'captcha' => strtolower($freshCode),
            'website' => '',
        ]);

        $okResponse->assertStatus(201)->assertJsonPath('ok', true);

        $this->assertFalse(Schema::hasColumn('enquiries', 'email'));
        $saved = Enquiry::query()->firstOrFail();
        $this->assertSame('Aarav Sharma', $saved->full_name);
        $this->assertSame('9876543210', $saved->mobile);
        $this->assertSame('PHP & Laravel Development', $saved->course); // HTML stripped
        $this->assertSame('new', $saved->status); // Cannot be mass-assigned

        // Replay of the already-used valid code must fail
        $replayUsed = $this->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'mobile' => '9876543210',
            'course' => 'Data Science with AI',
            'source' => 'popup_modal',
            'captcha' => $freshCode,
            'website' => '',
        ]);
        $replayUsed->assertStatus(422)->assertJsonValidationErrors(['captcha']);
    }

    public function test_honeypot_blocks_automated_bots(): void
    {
        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();
        $code = $captchaService->generate($session);

        $response = $this->withSession($session->all())->postJson('/enquiries', [
            'full_name' => 'Bot User',
            'mobile' => '9876543210',
            'course' => 'Full Stack Development',
            'source' => 'popup_modal',
            'captcha' => $code,
            'website' => 'https://spam.example.com',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['website']);
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_rate_limiter_throttles_excessive_enquiry_requests(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $res = $this->postJson('/enquiries', [
                'full_name' => 'Test User',
                'mobile' => '9876543210',
                'course' => 'Data Science with AI',
                'source' => 'popup_modal',
                'captcha' => 'AAAAA',
            ]);
            $res->assertStatus(422);
        }

        $throttled = $this->postJson('/enquiries', [
            'full_name' => 'Test User',
            'mobile' => '9876543210',
            'course' => 'Data Science with AI',
            'source' => 'popup_modal',
            'captcha' => 'AAAAA',
        ]);
        $throttled->assertStatus(429);
    }

    public function test_contact_page_saves_email_and_message_to_contact_messages_table(): void
    {
        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();
        $code = $captchaService->generate($session);

        $response = $this->withSession($session->all())->post('/contact', [
            'full_name' => 'Priya Verma',
            'mobile' => '9876543210',
            'email' => 'priya@example.com',
            'course' => 'Data Science with AI',
            'message' => '<script>alert(1)</script>Need weekend batch details.',
            'captcha' => $code,
            'website' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');

        $this->assertTrue(Schema::hasColumn('contact_messages', 'email'));
        $saved = ContactMessage::query()->firstOrFail();
        $this->assertSame('Priya Verma', $saved->full_name);
        $this->assertSame('9876543210', $saved->mobile);
        $this->assertSame('priya@example.com', $saved->email);
        $this->assertSame('alert(1)Need weekend batch details.', $saved->message);
    }
}
