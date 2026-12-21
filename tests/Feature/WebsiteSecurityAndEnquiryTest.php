<?php

namespace Tests\Feature;

use App\Models\CampusProposal;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\StudentRegistration;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Mockery;
use Tests\TestCase;

class WebsiteSecurityAndEnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_load_with_security_headers(): void
    {
        $routes = [
            '/',
            '/about',
            '/trainings',
            '/services',
            '/contact',
            '/career-transformation',
            '/campus-training/six-months-live-projects',
            '/programs/ai-data-science',
            '/programs/full-stack-development',
            '/programs/ai-powered-software-testing',
            '/programs/other-it-trainings',
            '/privacy-policy',
            '/terms-and-conditions',
            '/disclaimer',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);

            $response->assertStatus(200);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $csp = (string) $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("script-src 'self'", $csp);
            $this->assertStringNotContainsString("'unsafe-inline'", $csp);
        }
    }

    public function test_homepage_contains_new_ui_elements_and_3_second_modal_config(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-auto-enquiry="1"', false);
        $response->assertSee('data-enquiry-delay="3000"', false);
        $response->assertSee('kts-trust-marquee-track', false);
        $response->assertSee('css/app.css?v=', false);
        $response->assertSee('js/app.js?v=', false);
        $response->assertSee('favicon.ico', false);
        $response->assertSee('Technology Training &amp; Digital Solutions', false);
        $response->assertSee('Future-Ready Career', false);
        $response->assertSee('Career Transformation', false);
        $response->assertSee('Six Months Live Project', false);
        $response->assertSee('Let&rsquo;s Talk About Your Career Goals', false);
        $response->assertSee('id="modal_email"', false);
        $response->assertSee('id="modal_qualification"', false);
        $response->assertSee('id="modal_message"', false);
        $response->assertSee('+91 7048993705', false);
        $response->assertDontSee('98765 43210', false);
    }

    public function test_inline_form_pages_disable_auto_enquiry_modal(): void
    {
        foreach (['/contact', '/career-transformation', '/campus-training/six-months-live-projects'] as $route) {
            $res = $this->get($route);
            $res->assertStatus(200);
            $res->assertSee('data-auto-enquiry="0"', false);
        }

        $contactResponse = $this->get('/contact');
        $contactResponse->assertSee('+91 70489 93705', false);
        $contactResponse->assertDontSee('98765 43210', false);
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
            'course' => 'AI & Data Science',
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
            'course' => 'AI & Data Science',
            'source' => 'popup_modal',
            'captcha' => $code,
            'website' => '',
        ]);
        $replayOldCode->assertStatus(422)->assertJsonValidationErrors(['captcha']);

        // Generate fresh code, submit validly with new fields, verify DB persistence & mass-assignment safety
        $freshCode = $captchaService->generate($session);
        $okResponse = $this->withSession($session->all())->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'mobile' => '98765 43210',
            'qualification' => 'B.Tech / B.E.',
            'course' => '<b>PHP & Laravel Development</b>',
            'message' => '<script>alert(1)</script>Interested in evening batch',
            'source' => 'popup_modal',
            'status' => 'hacked_status',
            'ip_address' => '1.1.1.1',
            'captcha' => strtolower($freshCode),
            'website' => '',
        ]);

        $okResponse->assertStatus(201)->assertJsonPath('ok', true);

        $this->assertTrue(Schema::hasColumn('enquiries', 'email'));
        $this->assertTrue(Schema::hasColumn('enquiries', 'qualification'));
        $this->assertTrue(Schema::hasColumn('enquiries', 'message'));

        $saved = Enquiry::query()->firstOrFail();
        $this->assertSame('Aarav Sharma', $saved->full_name);
        $this->assertSame('aarav@example.com', $saved->email);
        $this->assertSame('9876543210', $saved->mobile);
        $this->assertSame('B.Tech / B.E.', $saved->qualification);
        $this->assertSame('PHP & Laravel Development', $saved->course); // HTML stripped
        $this->assertSame('alert(1)Interested in evening batch', $saved->message);
        $this->assertSame('new', $saved->status); // Cannot be mass-assigned

        // Replay of the already-used valid code must fail
        $replayUsed = $this->postJson('/enquiries', [
            'full_name' => 'Aarav Sharma',
            'mobile' => '9876543210',
            'course' => 'AI & Data Science',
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
                'course' => 'AI & Data Science',
                'source' => 'popup_modal',
                'captcha' => 'AAAAA',
            ]);
            $res->assertStatus(422);
        }

        $throttled = $this->postJson('/enquiries', [
            'full_name' => 'Test User',
            'mobile' => '9876543210',
            'course' => 'AI & Data Science',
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

    public function test_career_transformation_registration_saves_record_and_stores_valid_photo_privately(): void
    {
        Storage::fake('local');

        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();

        // Reject spoofed non-image payload even if named .jpg
        $fakeCode = $captchaService->generate($session);
        $badUpload = UploadedFile::fake()->create('fake-shell.jpg', 12, 'image/jpeg');

        $badResponse = $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'Full Stack Development',
            'photo' => $badUpload,
            'full_name' => 'Ananya Gupta',
            'mobile' => '7048993705',
            'email' => 'ananya@example.com',
            'graduation_qualification' => 'B.Tech / B.E.',
            'graduation_passout_year' => '2025',
            'father_name' => 'Rakesh Gupta',
            'guardian_mobile' => '9876543210',
            'current_street_address' => 'Sector 4, Greater Noida West',
            'current_city' => 'Noida',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201301',
            'permanent_street_address' => 'Civil Lines',
            'permanent_city' => 'Gorakhpur',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '273001',
            'declaration' => '1',
            'captcha' => $fakeCode,
            'website' => '',
        ]);
        $badResponse->assertSessionHasErrors(['photo']);
        $this->assertDatabaseCount('student_registrations', 0);

        // Valid PNG photo + full v2 registration persists cleanly (real 1x1 PNG bytes, no GD dependency)
        $goodCode = $captchaService->generate($session);
        $validPngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $realPhoto = UploadedFile::fake()->createWithContent('student.png', $validPngBytes);

        $okResponse = $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'AI-Powered Data Science',
            'photo' => $realPhoto,
            'full_name' => 'Ananya Gupta',
            'date_of_birth' => '2003-05-14',
            'mobile' => '70489 93705',
            'whatsapp_number' => '7048993705',
            'secondary_mobile' => '9123456789',
            'email' => 'ananya@example.com',
            'secondary_email' => 'ananya.alt@example.com',
            'graduation_qualification' => 'B.Tech / B.E.',
            'graduation_passout_year' => '2025',
            'masters_qualification' => 'M.Tech AI',
            'masters_passout_year' => '2027',
            'father_name' => 'Rakesh Gupta',
            'guardian_name' => 'Rakesh Gupta',
            'guardian_mobile' => '9876543210',
            'guardian_relationship' => 'Father',
            'current_street_address' => 'Sector 4, Greater Noida West',
            'current_city' => 'Noida',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201301',
            'permanent_street_address' => 'Civil Lines, Ward 12',
            'permanent_city' => 'Gorakhpur',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '273001',
            'heard_about' => ['Old Candidate', 'Google', 'LinkedIn'],
            'reference_contact' => 'rahul.alumni@example.com',
            'declaration' => '1',
            'captcha' => $goodCode,
            'website' => '',
        ]);

        $okResponse->assertRedirect();
        $okResponse->assertSessionHas('registration_success');
        $okResponse->assertSessionMissing('registration_view_url');
        $okResponse->assertSessionMissing('registration_pdf_url');

        // Success confirmation must NOT show internal ID (#1, #2, etc.) and must NOT render View/Download buttons on the website page
        $flashMessage = (string) $this->app['session']->get('registration_success');
        $this->assertStringNotContainsString('#', $flashMessage);
        $this->assertSame(
            'Congratulations, Ananya Gupta! Your Career Transformation registration has been submitted successfully.',
            $flashMessage
        );
        $this->get('/career-transformation')
            ->assertStatus(200)
            ->assertDontSee('kts-btn-view-doc', false)
            ->assertDontSee('kts-btn-download-doc', false);

        $saved = StudentRegistration::query()->firstOrFail();
        $this->assertSame('Ananya Gupta', $saved->full_name);
        $this->assertSame('9123456789', $saved->secondary_mobile);
        $this->assertSame('ananya.alt@example.com', $saved->secondary_email);
        $this->assertSame('B.Tech / B.E.', $saved->graduation_qualification);
        $this->assertSame('2025', $saved->graduation_passout_year);
        $this->assertSame('M.Tech AI', $saved->masters_qualification);
        $this->assertSame('2027', $saved->masters_passout_year);
        $this->assertSame('Rakesh Gupta', $saved->father_name);
        $this->assertSame('Father', $saved->guardian_relationship);
        $this->assertSame('Sector 4, Greater Noida West', $saved->current_street_address);
        $this->assertSame('201301', $saved->current_pin_code);
        $this->assertSame('Gorakhpur', $saved->permanent_city);
        $this->assertSame('273001', $saved->permanent_pin_code);
        $this->assertSame('Old Candidate, Google, LinkedIn', $saved->heard_about);
        $this->assertSame('rahul.alumni@example.com', $saved->reference_contact);
        $this->assertSame('new', $saved->status);
        $this->assertNotNull($saved->photo_path);
        $this->assertStringStartsWith('student-photos/', $saved->photo_path);
        Storage::disk('local')->assertExists($saved->photo_path);

        // Unsigned access to private student record/PDF/photo must be blocked (403)
        $this->get('/career-transformation/record/'.$saved->id.'/view')->assertStatus(403);
        $this->get('/career-transformation/record/'.$saved->id.'/download')->assertStatus(403);
        $this->get('/career-transformation/record/'.$saved->id.'/photo')->assertStatus(403);

        // Signed View and Download links (used in email buttons) must render complete details & PDF
        $viewUrl = URL::signedRoute('career.registration.view', ['registration' => $saved->id]);
        $pdfUrl = URL::signedRoute('career.registration.pdf', ['registration' => $saved->id]);

        $viewRes = $this->get($viewUrl);
        $viewRes->assertStatus(200);
        $viewRes->assertSee('STUDENT REGISTRATION DETAILS', false);
        $viewRes->assertSee('Ananya Gupta', false);
        $viewRes->assertSee('6. Reference Information', false);
        $viewRes->assertSee('273001', false);

        $pdfRes = $this->get($pdfUrl);
        $pdfRes->assertStatus(200);
        $pdfRes->assertHeader('Content-Type', 'application/pdf');
        $pdfBytes = (string) $pdfRes->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $pdfBytes);
        $this->assertStringContainsString('STUDENT REGISTRATION DETAILS', $pdfBytes);
        $this->assertStringContainsString('Ananya Gupta', $pdfBytes);
        $this->assertStringContainsString('%%EOF', $pdfBytes);
    }

    public function test_campus_six_month_proposal_saves_record(): void
    {
        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();
        $code = $captchaService->generate($session);

        $response = $this->withSession($session->all())->post('/campus-training/proposal', [
            'full_name' => 'Siddharth Mishra',
            'email' => 'siddharth@college.edu',
            'mobile' => '7048993705',
            'college' => 'ABES Engineering College',
            'current_status' => 'Student',
            'program' => 'Six Month Live Projects',
            'student_count' => '11 - 30 Students',
            'captcha' => $code,
            'website' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('proposal_success');

        $saved = CampusProposal::query()->firstOrFail();
        $this->assertSame('Siddharth Mishra', $saved->full_name);
        $this->assertSame('ABES Engineering College', $saved->college);
        $this->assertSame('Six Month Live Projects', $saved->program);
        $this->assertSame('11 - 30 Students', $saved->student_count);
    }

    public function test_phpmailer_builds_safe_mime_message_and_blocks_header_injection(): void
    {
        config([
            'mail.from.address' => 'info@ktstechai.com',
            'mail.from.name' => 'KtsTechAi',
            'mail.to.address' => 'owner@ktstechai.com',
            'mail.to.name' => 'KtsTechAi Admin',
        ]);

        /** @var PhpMailerService $service */
        $service = app(PhpMailerService::class);
        $mailer = $service->buildMailer(
            subject: "New Enquiry\r\nBcc: evil@attacker.com",
            heading: 'New Contact Us Message',
            intro: 'Details below:',
            rows: [
                'Full Name' => 'Aarav <script>alert(1)</script>',
                'Mobile Number' => '7048993705',
            ],
            replyToEmail: "priya@example.com\r\nBcc: evil@attacker.com",
            replyToName: "Priya\r\nInjected",
        );

        $this->assertTrue($mailer->preSend());
        $mime = $mailer->getSentMIMEMessage();

        $this->assertStringContainsString('To: KtsTechAi Admin <owner@ktstechai.com>', $mime);
        $this->assertStringContainsString('From: KtsTechAi <info@ktstechai.com>', $mime);
        $this->assertEmpty($mailer->getReplyToAddresses());
        $this->assertStringNotContainsString("\nBcc:", $mime);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $mailer->Body);
    }

    public function test_registration_email_uses_custom_subject_body_buttons_and_pdf_attachment(): void
    {
        config([
            'mail.from.address' => 'info@ktstechai.com',
            'mail.from.name' => 'KtsTechAi',
            'mail.to.address' => 'owner@ktstechai.com',
            'mail.to.name' => 'KtsTechAi Admin',
        ]);

        $reg = new StudentRegistration([
            'course' => 'AI-Powered Software Testing',
            'full_name' => 'Riya Sharma',
            'mobile' => '9000012345',
            'email' => 'riya.sharma@example.com',
            'graduation_qualification' => 'B.Tech - Computer Science',
            'graduation_passout_year' => '2025',
            'father_name' => 'Anil Sharma',
            'guardian_mobile' => '9000054321',
            'guardian_relationship' => 'Father',
            'current_street_address' => 'Flat 204, Knowledge Park Road',
            'current_city' => 'Greater Noida West',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201306',
            'permanent_street_address' => 'House 18, Sector 12',
            'permanent_city' => 'Ghaziabad',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '201010',
            'heard_about' => 'LinkedIn, Friend',
            'reference_contact' => 'demo.reference@example.com',
            'declaration_accepted' => true,
        ]);
        $reg->id = 42;
        $reg->created_at = now();

        /** @var PhpMailerService $service */
        $service = app(PhpMailerService::class);
        $mailer = $service->buildRegistrationMailer(
            $reg,
            'https://ktstechai.com/career-transformation/record/42/view?signature=abc',
            'https://ktstechai.com/career-transformation/record/42/download?signature=xyz',
        );

        $this->assertTrue($mailer->preSend());
        $mime = $mailer->getSentMIMEMessage();

        $this->assertSame('New Student Registration | AI-Powered Software Testing | Riya Sharma', $mailer->Subject);
        $this->assertStringContainsString('Dear KtsTechAi Team,', $mailer->Body);
        $this->assertStringContainsString('A new student registration has been successfully submitted through the Career Transformation Program.', $mailer->Body);
        $this->assertStringContainsString('info@ktstechai.com', $mailer->Body);
        $normalizedBody = preg_replace('/\s+/', ' ', $mailer->Body) ?? '';
        $this->assertStringContainsString('> View </a>', $normalizedBody);
        $this->assertStringContainsString('> Download </a>', $normalizedBody);
        $this->assertStringContainsString('https://ktstechai.com/career-transformation/record/42/view?signature=abc', $mailer->Body);
        $this->assertStringContainsString('https://ktstechai.com/career-transformation/record/42/download?signature=xyz', $mailer->Body);
        $this->assertStringContainsString('application/pdf', $mime);
        $this->assertStringContainsString('KtsTechAi-Registration-Riya-Sharma.pdf', $mime);
    }

    public function test_controllers_invoke_phpmailer_on_all_four_submissions(): void
    {
        $mockMailer = Mockery::mock(PhpMailerService::class);
        $mockMailer->shouldReceive('sendEnquiryNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendContactNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendRegistrationNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendCampusProposalNotification')->once()->andReturn(true);
        $this->app->instance(PhpMailerService::class, $mockMailer);

        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();

        $code1 = $captchaService->generate($session);
        $this->withSession($session->all())->postJson('/enquiries', [
            'full_name' => 'Rohan Kumar',
            'mobile' => '7048993705',
            'course' => 'Full Stack Development',
            'source' => 'popup_modal',
            'captcha' => $code1,
            'website' => '',
        ])->assertStatus(201);

        $code2 = $captchaService->generate($session);
        $this->withSession($session->all())->post('/contact', [
            'full_name' => 'Neha Singh',
            'mobile' => '7048993705',
            'email' => 'neha@example.com',
            'course' => 'AI & Data Science',
            'message' => 'Please share batch timing.',
            'captcha' => $code2,
            'website' => '',
        ])->assertRedirect();

        $code3 = $captchaService->generate($session);
        $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'Full Stack Development',
            'full_name' => 'Karan Verma',
            'mobile' => '7048993705',
            'email' => 'karan@example.com',
            'graduation_qualification' => 'MCA',
            'graduation_passout_year' => '2025',
            'father_name' => 'Rajesh Verma',
            'guardian_mobile' => '9876543210',
            'current_street_address' => 'Sector 4, Noida',
            'current_city' => 'Noida',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201301',
            'permanent_street_address' => 'Sector 4, Noida',
            'permanent_city' => 'Noida',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '201301',
            'declaration' => '1',
            'captcha' => $code3,
            'website' => '',
        ])->assertRedirect();

        $code4 = $captchaService->generate($session);
        $this->withSession($session->all())->post('/campus-training/proposal', [
            'full_name' => 'Meera Patel',
            'email' => 'meera@college.edu',
            'mobile' => '7048993705',
            'college' => 'GL Bajaj',
            'current_status' => 'Faculty / TPO',
            'program' => 'Six Month Live Projects',
            'captcha' => $code4,
            'website' => '',
        ])->assertRedirect();
    }
}
