<?php

namespace Tests\Feature;

use App\Models\CampusProposal;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\ProjectConsultation;
use App\Models\StudentRegistration;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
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
            '/campus-training/ai-enabled-java-full-stack',
            '/campus-training/generative-ai-development',
            '/campus-training/ai-software-testing-automation',
            '/campus-training/python-ai-machine-learning',
            '/campus-training/coding-placement-readiness',
            '/campus-training/faculty-tech-transformation',
            '/programs/ai-data-science',
            '/programs/full-stack-development',
            '/programs/ai-powered-software-testing',
            '/programs/ai-powered-devops-cloud',
            '/programs/ai-powered-python-automation',
            '/programs/ai-powered-cyber-security',
            '/programs/ai-security-llm-protection',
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
            $this->assertStringContainsString("frame-src 'self' https://www.google.com https://maps.google.com", $csp);
            $this->assertStringNotContainsString("'unsafe-inline'", $csp);
            $this->assertStringNotContainsString('career transformation program', strtolower((string) $response->getContent()));
        }
    }

    public function test_about_page_contains_redesigned_sections(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About KtsTechAi', false);
        $response->assertSee('Builds Skills.', false);
        $response->assertSee('Solutions That Move Business Forward.', false);
        $response->assertSee('Our Story', false);
        $response->assertSee('What Sets Us Apart', false);
        $response->assertSee('Our Learning &amp; Technology Focus', false);
        $response->assertSee('AI &amp; Generative AI', false);
        $response->assertSee('Data Science', false);
        $response->assertSee('Full Stack Development', false);
        $response->assertSee('AI-Powered Software Testing', false);
        $response->assertSee('Digital Solutions', false);
        $response->assertSee('AI-Powered DevOps &amp; Cloud Engineering', false);
        $response->assertSee('Our Approach', false);
        $response->assertSee('kts-approach-chevron-badge', false);

        $servicesResponse = $this->get('/services');
        $servicesResponse->assertStatus(200);
        $servicesResponse->assertSee('kts-services-hero', false);
        $servicesResponse->assertSee('data-open-consultation', false);
        $servicesResponse->assertSee('id="consultationModal"', false);
        $servicesResponse->assertSee('Project Consultation', false);
        $servicesResponse->assertSee('OUR SERVICES', false);
        $servicesResponse->assertSee('Software Services', false);

        $trainingsResponse = $this->get('/trainings');
        $trainingsResponse->assertStatus(200);
        $trainingsResponse->assertSee('kts-trainings-landing-hero', false);
        $trainingsResponse->assertSee('Campus Training Programs', false);
        $trainingsResponse->assertSee('Six-Month Industry-Oriented Live Project Program | Internship', false);
        $trainingsResponse->assertSee('Skill Development', false);
        $trainingsResponse->assertSee('Generative AI &amp; AI Application Development', false);
        $trainingsResponse->assertSee('Faculty Tech Transformation Program', false);

        $contactHeroRes = $this->get('/contact');
        $contactHeroRes->assertStatus(200);
        $contactHeroRes->assertSee('WE&rsquo;RE HERE TO HELP', false);
        $contactHeroRes->assertSee('Expert Guidance.', false);

        $careerHeroRes = $this->get('/career-transformation');
        $careerHeroRes->assertStatus(200);
        $careerHeroRes->assertSee('Student Registration.', false);
        $careerHeroRes->assertDontSee('CAREER TRANSFORMATION PROGRAM', false);
    }

    public function test_homepage_contains_new_ui_elements_and_3_second_modal_config(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-auto-enquiry="1"', false);
        $response->assertSee('data-enquiry-delay="3000"', false);
        $response->assertSee('kts-trust-marquee-track', false);
        $response->assertDontSee('kts-topbar-marquee-track', false);
        $response->assertSee('css/app.css?v=', false);
        $response->assertSee('js/app.js?v=', false);
        $response->assertSee('favicon.ico', false);
        $response->assertSee('Technology Training &amp; Digital Solutions', false);
        $response->assertSee('<span class="text-lime">Future-Ready Career</span>', false);
        $response->assertSee('Career Transformation', false);
        $response->assertSee('Professional Training', false);
        $response->assertSee('Campus / College Training Program', false);
        $response->assertSee('AI Powered Cyber Security', false);
        $response->assertSee('AI-Enabled Java Full Stack Development', false);
        $response->assertSee('AI-Enabled Python Full Stack Development', false);
        $response->assertSee('Coding &amp; Placement Readiness', false);
        $response->assertSee('Let&rsquo;s Talk About Your Career Goals', false);
        $response->assertSee('id="modal_email"', false);
        $response->assertSee('id="modal_qualification"', false);
        $response->assertSee('id="modal_message"', false);
        $response->assertSee('+91 7048993705', false);
        $response->assertDontSee('98765 43210', false);
        $response->assertSee('AI-Powered DevOps &amp; Cloud Engineering', false);
        $response->assertSee('/programs/ai-powered-devops-cloud', false);
        $response->assertSee('AI-Powered Python &amp; Intelligent Automation', false);
        $response->assertSee('/programs/ai-powered-python-automation', false);
        $response->assertSee('AI Security &amp; LLM Protection', false);
        $response->assertSee('/programs/ai-security-llm-protection', false);
        $response->assertSee('AI-Powered Cybersecurity', false);
        $response->assertSee('images/cards/01_AI_Data_Science.webp', false);
        $response->assertSee('images/cards/01_Custom_Software_Development.webp', false);
        $response->assertSee('images/cards/04_Digital_Marketing.webp', false);
        $response->assertSee('Custom Software Development', false);
        $response->assertSee('Mobile App Development', false);
        $response->assertSee('Cloud &amp; DevOps Solutions', false);
        $response->assertSee('Digital Marketing', false);

        $dataScienceRes = $this->get('/programs/ai-data-science');
        $dataScienceRes->assertStatus(200);
        $dataScienceRes->assertSee('kts-prog-hero-ai-ds', false);
        $dataScienceRes->assertSee('kts-hero-pill-row', false);
        $dataScienceRes->assertSee('Industry-Aligned', false);

        $testingRes = $this->get('/programs/ai-powered-software-testing');
        $testingRes->assertStatus(200);
        $testingRes->assertSee('kts-prog-hero-testing', false);
        $testingRes->assertSee('job-ready QA professional.', false);
        $testingRes->assertSee('Automation', false);

        $aiSecurityRes = $this->get('/programs/ai-security-llm-protection');
        $aiSecurityRes->assertStatus(200);
        $aiSecurityRes->assertSee('kts-prog-hero-ai-security', false);
        $aiSecurityRes->assertSee('LLM Protection', false);
        $aiSecurityRes->assertSee('OWASP LLM Top 10', false);

        $devopsRes = $this->get('/programs/ai-powered-devops-cloud');
        $devopsRes->assertStatus(200);
        $devopsRes->assertSee('kts-prog-hero-devops', false);
        $devopsRes->assertSee('DevOps &amp; Cloud Engineering', false);
        $devopsRes->assertSee('DevOps Fundamentals &amp; Linux', false);
        $devopsRes->assertSee('Infrastructure as Code (Terraform)', false);
        $devopsRes->assertSee('Ready to Build Your DevOps Career?', false);

        $pythonRes = $this->get('/programs/ai-powered-python-automation');
        $pythonRes->assertStatus(200);
        $pythonRes->assertSee('kts-prog-hero-python', false);
        $pythonRes->assertSee('Intelligent Automation', false);
        $pythonRes->assertSee('1. Python Programming Fundamentals', false);
        $pythonRes->assertSee('7. RAG, AI Agents &amp; Intelligent Workflows', false);
        $pythonRes->assertSee('Ready to Build with Python &amp; AI?', false);

        $cyberRes = $this->get('/programs/ai-powered-cyber-security');
        $cyberRes->assertStatus(200);
        $cyberRes->assertSee('kts-prog-hero-cyber', false);
        $cyberRes->assertSee('Cyber Security', false);
        $cyberRes->assertSee('Network', false);
        $cyberRes->assertSee('Hands-on', false);

        $javaCampusRes = $this->get('/campus-training/ai-enabled-java-full-stack');
        $javaCampusRes->assertStatus(200);
        $javaCampusRes->assertSee('kts-skill-hero-java', false);
        $javaCampusRes->assertSee('Six-Month Learning Roadmap', false);
        $javaCampusRes->assertSee('Program Completion Certificate', false);

        $genAiRes = $this->get('/campus-training/generative-ai-development');
        $genAiRes->assertStatus(200);
        $genAiRes->assertSee('kts-skill-hero-genai', false);
        $genAiRes->assertSee('2-Week Learning Plan', false);

        $testingCampusRes = $this->get('/campus-training/ai-software-testing-automation');
        $testingCampusRes->assertStatus(200);
        $testingCampusRes->assertSee('kts-skill-hero-testing', false);
        $testingCampusRes->assertSee('Test Automation with Playwright', false);

        $pythonMlRes = $this->get('/campus-training/python-ai-machine-learning');
        $pythonMlRes->assertStatus(200);
        $pythonMlRes->assertSee('kts-skill-hero-python-ml', false);
        $pythonMlRes->assertSee('Python for AI &amp;', false);

        $codingRes = $this->get('/campus-training/coding-placement-readiness');
        $codingRes->assertStatus(200);
        $codingRes->assertSee('kts-skill-hero-coding', false);
        $codingRes->assertSee('Data Structures &amp; Algorithms', false);

        $facultyRes = $this->get('/campus-training/faculty-tech-transformation');
        $facultyRes->assertStatus(200);
        $facultyRes->assertSee('kts-skill-hero-faculty', false);
        $facultyRes->assertSee('Tech Transformation Program', false);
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
        $contactResponse->assertSee('id="contact_enquiry_type"', false);
        $contactResponse->assertSee('id="contact_course"', false);
        $contactResponse->assertSee('id="contact_preferred_mode"', false);
        $contactResponse->assertSee('id="contact_message"', false);
        $contactResponse->assertSee('https://www.google.com/maps/embed?pb=', false);
        $contactResponse->assertSee('https://maps.app.goo.gl/FFV3PcSzD3w8wTBh6', false);
        $contactResponse->assertSee('Our Location', false);
        $contactResponse->assertDontSee('style="border:0;"', false);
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

        // Missing required enquiry_type must fail validation cleanly
        $invalidRes = $this->from('/contact')
            ->withSession($session->all())
            ->post('/contact', [
                'full_name' => 'Priya Verma',
                'mobile' => '9876543210',
                'course' => 'AI & Data Science',
                'captcha' => $code,
                'website' => '',
            ]);
        $invalidRes->assertRedirect('/contact');
        $invalidRes->assertSessionHasErrors(['enquiry_type']);

        $freshCode = $captchaService->generate($session);
        $response = $this->withSession($session->all())->post('/contact', [
            'full_name' => 'Priya Verma',
            'mobile' => '9876543210',
            'email' => 'priya@example.com',
            'enquiry_type' => 'Training Program Enquiry',
            'course' => 'AI & Data Science',
            'preferred_contact_mode' => 'WhatsApp',
            'message' => '<script>alert(1)</script>Need weekend batch details.',
            'captcha' => $freshCode,
            'website' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');

        $this->assertTrue(Schema::hasColumn('contact_messages', 'email'));
        $this->assertTrue(Schema::hasColumn('contact_messages', 'enquiry_type'));
        $this->assertTrue(Schema::hasColumn('contact_messages', 'preferred_contact_mode'));
        $saved = ContactMessage::query()->firstOrFail();
        $this->assertSame('Priya Verma', $saved->full_name);
        $this->assertSame('9876543210', $saved->mobile);
        $this->assertSame('priya@example.com', $saved->email);
        $this->assertSame('Training Program Enquiry', $saved->enquiry_type);
        $this->assertSame('AI & Data Science', $saved->course);
        $this->assertSame('WhatsApp', $saved->preferred_contact_mode);
        $this->assertSame('alert(1)Need weekend batch details.', $saved->message);
    }

    public function test_career_transformation_registration_saves_record_and_verifies_signed_pdf_and_view(): void
    {
        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();

        // Required fields in registration form (First Name, Last Name, Relationship, Mode, Educational, Guardian)
        $badCode = $captchaService->generate($session);
        $badResponse = $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'Full Stack Development',
            'mobile' => '7048993705',
            'email' => 'ananya@example.com',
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
            'captcha' => $badCode,
            'website' => '',
        ]);
        $badResponse->assertSessionHasErrors([
            'preferred_training_mode',
            'first_name',
            'last_name',
            'qualification',
            'specialization',
            'college',
            'passing_year',
            'current_status',
            'guardian_name',
            'guardian_relationship',
            'guardian_mobile',
        ]);
        $this->assertDatabaseCount('student_registrations', 0);

        // Full submission persists cleanly with First Name, Last Name, Relationship & zero photo upload
        $goodCode = $captchaService->generate($session);

        $okResponse = $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'AI-Powered Software Testing',
            'preferred_training_mode' => 'Online (Live Interactive)',
            'first_name' => 'Shyam',
            'last_name' => 'Kumar',
            'date_of_birth' => '1996-11-10',
            'mobile' => '99999 99999',
            'whatsapp_number' => '9911201061',
            'email' => 'test@gmail.com',
            'qualification' => 'BCA / MCA',
            'specialization' => 'Computer Applications',
            'college' => 'AKTU',
            'passing_year' => '2025',
            'current_status' => 'Fresher',
            'guardian_name' => 'Shyam Singh',
            'guardian_relationship' => 'Father',
            'guardian_mobile' => '8888888888',
            'current_street_address' => 'Gaur City',
            'current_city' => 'Greater Noida West',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201009',
            'permanent_street_address' => 'Gaur City',
            'permanent_city' => 'Greater Noida West',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '201009',
            'heard_about' => ['Friend', 'Old Candidate', 'LinkedIn'],
            'reference_name' => 'Rahul Sharma',
            'reference_mobile' => '9123456789',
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
            'Congratulations, Shyam Kumar! Your Career Transformation registration has been submitted successfully. Your registration details have been sent to your email address.',
            $flashMessage
        );
        $this->withSession(['registration_success' => $flashMessage])
            ->get('/career-transformation')
            ->assertStatus(200)
            ->assertSee('data-swal-auto="1"', false)
            ->assertSee('data-swal-title="Registration Successfully"', false)
            ->assertSee('data-swal-timer="10000"', false)
            ->assertSee('Auto closing in <strong id="ktsSwalSeconds">10</strong>s', false)
            ->assertSee('id="ktsSwalBackdrop"', false)
            ->assertSee('id="reg_first_name"', false)
            ->assertSee('id="reg_last_name"', false)
            ->assertSee('id="reg_guardian_relationship"', false)
            ->assertSee('id="reg_training_mode"', false)
            ->assertSee('id="regResetBtn"', false)
            ->assertSee('<span>Reset</span>', false)
            ->assertSee('<span>Submit</span>', false)
            ->assertSee('kts-heard-grid', false)
            ->assertSee('Registration Successfully', false)
            ->assertDontSee('kts-btn-view-doc', false)
            ->assertDontSee('kts-btn-download-doc', false)
            ->assertDontSee('id="reg_photo"', false);

        $saved = StudentRegistration::query()->firstOrFail();
        $this->assertSame('Shyam', $saved->first_name);
        $this->assertSame('Kumar', $saved->last_name);
        $this->assertSame('Shyam Kumar', $saved->full_name);
        $this->assertSame('Father', $saved->guardian_relationship);
        $this->assertSame('AI-Powered Software Testing', $saved->course);
        $this->assertSame('Online (Live Interactive)', $saved->preferred_training_mode);
        $this->assertSame('BCA / MCA', $saved->qualification);
        $this->assertSame('Computer Applications', $saved->specialization);
        $this->assertSame('AKTU', $saved->college);
        $this->assertSame('2025', $saved->passing_year);
        $this->assertSame('Fresher', $saved->current_status);
        $this->assertSame('Shyam Singh', $saved->guardian_name);
        $this->assertSame('8888888888', $saved->guardian_mobile);
        $this->assertSame('Gaur City', $saved->current_street_address);
        $this->assertSame('201009', $saved->current_pin_code);
        $this->assertSame('Friend, Old Candidate, LinkedIn', $saved->heard_about);
        $this->assertSame('Rahul Sharma', $saved->reference_name);
        $this->assertSame('9123456789', $saved->reference_mobile);
        $this->assertNull($saved->photo_path);
        $this->assertSame('new', $saved->status);

        // Unsigned access to private student record/PDF must be blocked (403)
        $this->get('/career-transformation/record/'.$saved->id.'/view')->assertStatus(403);
        $this->get('/career-transformation/record/'.$saved->id.'/download')->assertStatus(403);

        // Signed View and Download links (used in email buttons) must match exact 1-page record format
        $viewUrl = URL::signedRoute('career.registration.view', ['registration' => $saved->id]);
        $pdfUrl = URL::signedRoute('career.registration.pdf', ['registration' => $saved->id]);

        $viewRes = $this->get($viewUrl);
        $viewRes->assertStatus(200);
        $viewRes->assertSee('STUDENT REGISTRATION RECORD', false);
        $viewRes->assertSee('STUDENT PHOTO', false);
        $viewRes->assertSee('1. PERSONAL INFORMATION', false);
        $viewRes->assertSee('2. EDUCATIONAL DETAILS', false);
        $viewRes->assertSee('3. PARENT / GUARDIAN DETAILS', false);
        $viewRes->assertSee('4. ADDRESS DETAILS', false);
        $viewRes->assertSee('5. REFERENCE DETAILS', false);
        $viewRes->assertSee('Shyam Kumar', false);
        $viewRes->assertSee('First Name', false);
        $viewRes->assertSee('Last Name', false);
        $viewRes->assertSee('Relationship', false);
        $viewRes->assertSee('Father', false);
        $viewRes->assertSee('Rahul Sharma', false);

        $pdfRes = $this->get($pdfUrl);
        $pdfRes->assertStatus(200);
        $pdfRes->assertHeader('Content-Type', 'application/pdf');
        $pdfBytes = (string) $pdfRes->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $pdfBytes);
        $this->assertStringContainsString('STUDENT REGISTRATION RECORD', $pdfBytes);
        $this->assertStringContainsString('STUDENT PHOTO', $pdfBytes);
        $this->assertStringContainsString('35 x 45 mm', $pdfBytes);
        $this->assertStringContainsString('Confidential Student Record | Page 1 of 1', $pdfBytes);
        $this->assertStringContainsString('First Name', $pdfBytes);
        $this->assertStringContainsString('Last Name', $pdfBytes);
        $this->assertStringContainsString('Shyam Kumar', $pdfBytes);
        $this->assertStringContainsString('Father', $pdfBytes);
        $this->assertStringContainsString('%%EOF', $pdfBytes);
    }

    public function test_career_transformation_blocks_duplicate_mobile_or_email_with_error_message(): void
    {
        $mockMailer = Mockery::mock(PhpMailerService::class);
        $mockMailer->shouldReceive('sendRegistrationNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendStudentRegistrationConfirmation')->once()->andReturn(true);
        $this->app->instance(PhpMailerService::class, $mockMailer);

        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();

        $basePayload = [
            'course' => 'Full Stack Development',
            'preferred_training_mode' => 'Online (Live Interactive)',
            'first_name' => 'Aarav',
            'last_name' => 'Patel',
            'mobile' => '9876543210',
            'email' => 'Aarav.Patel@Example.com',
            'qualification' => 'B.Tech / B.E.',
            'specialization' => 'CSE',
            'college' => 'AKTU',
            'passing_year' => '2025',
            'current_status' => 'Student',
            'guardian_name' => 'Suresh Patel',
            'guardian_relationship' => 'Father',
            'guardian_mobile' => '9123456780',
            'current_street_address' => 'Sector 4, Greater Noida West',
            'current_city' => 'Noida',
            'current_state' => 'Uttar Pradesh',
            'current_country' => 'India',
            'current_pin_code' => '201301',
            'permanent_street_address' => 'Sector 4, Greater Noida West',
            'permanent_city' => 'Noida',
            'permanent_state' => 'Uttar Pradesh',
            'permanent_country' => 'India',
            'permanent_pin_code' => '201301',
            'declaration' => '1',
            'website' => '',
        ];

        // First submission succeeds cleanly
        $code1 = $captchaService->generate($session);
        $this->withSession($session->all())
            ->post('/career-transformation', array_merge($basePayload, ['captcha' => $code1]))
            ->assertRedirect()
            ->assertSessionHas('registration_success');

        $this->assertDatabaseCount('student_registrations', 1);

        // Second submission with same mobile (even with formatting spaces) & different email is rejected
        $code2 = $captchaService->generate($session);
        $dupMobileRes = $this->from('/career-transformation')
            ->withSession($session->all())
            ->followingRedirects()
            ->post('/career-transformation', array_merge($basePayload, [
                'course' => 'AI-Powered Data Science',
                'mobile' => '98765 43210',
                'email' => 'different.email@example.com',
                'captcha' => $code2,
            ]));

        $dupMobileRes->assertStatus(200);
        $dupMobileRes->assertSee('This user already exists.', false);
        $this->assertDatabaseCount('student_registrations', 1);

        // Third submission with different mobile & same email (different case) is rejected
        $code3 = $captchaService->generate($session);
        $dupEmailRes = $this->from('/career-transformation')
            ->withSession($session->all())
            ->post('/career-transformation', array_merge($basePayload, [
                'mobile' => '9111122222',
                'email' => 'aarav.patel@example.com',
                'captcha' => $code3,
            ]));

        $dupEmailRes->assertRedirect('/career-transformation');
        $dupEmailRes->assertSessionHasErrors([
            'duplicate' => 'This user already exists.',
            'email' => 'This user already exists.',
        ]);
        $dupEmailRes->assertSessionDoesntHaveErrors(['mobile']);
        $this->assertDatabaseCount('student_registrations', 1);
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
            'preferred_training_mode' => 'Hybrid (Online + Offline)',
            'first_name' => 'Riya',
            'last_name' => 'Sharma',
            'full_name' => 'Riya Sharma',
            'mobile' => '9000012345',
            'email' => 'riya.sharma@example.com',
            'qualification' => 'B.Tech / B.E.',
            'specialization' => 'CSE',
            'college' => 'AKTU',
            'passing_year' => '2025',
            'current_status' => 'Fresher',
            'guardian_name' => 'Anil Sharma',
            'guardian_relationship' => 'Father',
            'guardian_mobile' => '9000054321',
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
            'reference_name' => 'Rahul Sharma',
            'reference_mobile' => '9123456789',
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

        $this->assertSame('New Registration | Riya Sharma | AI-Powered Software Testing', $mailer->Subject);
        $this->assertStringContainsString('Dear KtsTechAi Team,', $mailer->Body);
        $this->assertStringContainsString('A new student registration has been successfully submitted through the Career Transformation Program.', $mailer->Body);
        $this->assertStringNotContainsString('Guardian Contact', $mailer->Body);
        $this->assertStringNotContainsString('First Name', $mailer->Body);
        $this->assertStringNotContainsString('First Name: Riya', $mailer->AltBody);
        $this->assertStringContainsString('info@ktstechai.com', $mailer->Body);
        $normalizedBody = preg_replace('/\s+/', ' ', $mailer->Body) ?? '';
        $this->assertStringContainsString('> View </a>', $normalizedBody);
        $this->assertStringContainsString('> Download </a>', $normalizedBody);
        $this->assertStringContainsString('https://ktstechai.com/career-transformation/record/42/view?signature=abc', $mailer->Body);
        $this->assertStringContainsString('https://ktstechai.com/career-transformation/record/42/download?signature=xyz', $mailer->Body);
        $this->assertStringContainsString('application/pdf', $mime);
        $this->assertStringContainsString('KtsTechAi-Registration-Riya-Sharma.pdf', $mime);

        $pdfBytes = app(\App\Services\RegistrationPdfService::class)->renderPdf($reg);
        $this->assertStringContainsString('First Name', $pdfBytes);
        $this->assertStringContainsString('Last Name', $pdfBytes);
        $this->assertStringContainsString('Riya', $pdfBytes);
        $this->assertStringContainsString('Sharma', $pdfBytes);
        $this->assertStringContainsString('Relationship', $pdfBytes);
        $this->assertStringContainsString('Father', $pdfBytes);
        $this->assertStringContainsString('Hybrid \\(Online + Offline\\)', $pdfBytes);
    }

    public function test_student_confirmation_email_uses_welcome_subject_and_registration_summary(): void
    {
        config([
            'mail.from.address' => 'info@ktstechai.com',
            'mail.from.name' => 'KtsTechAi',
            'mail.to.address' => 'owner@ktstechai.com',
            'mail.to.name' => 'KtsTechAi Admin',
        ]);

        $reg = new StudentRegistration([
            'course' => 'AI-Powered DevOps & Cloud Engineering',
            'preferred_training_mode' => 'Online (Live Interactive)',
            'first_name' => 'Aman',
            'last_name' => 'Kumar',
            'full_name' => 'Aman Kumar',
            'mobile' => '9000012345',
            'email' => 'aman.student@example.com',
            'declaration_accepted' => true,
        ]);
        $reg->id = 7;
        $reg->created_at = now();

        /** @var PhpMailerService $service */
        $service = app(PhpMailerService::class);
        $studentMailer = $service->buildStudentRegistrationMailer($reg);

        $this->assertTrue($studentMailer->preSend());
        $toAddresses = array_column($studentMailer->getToAddresses(), 0);
        $this->assertContains('aman.student@example.com', $toAddresses);
        $this->assertNotContains('owner@ktstechai.com', $toAddresses);

        $this->assertSame(
            'Registration Confirmed | Welcome to KtsTechAi Career Transformation Program',
            $studentMailer->Subject
        );
        $this->assertStringContainsString('Dear Aman Kumar,', $studentMailer->Body);
        $this->assertStringContainsString('Congratulations! Your registration has been successfully submitted.', $studentMailer->Body);
        $this->assertStringContainsString('Registration ID:', $studentMailer->Body);
        $this->assertStringContainsString('KTS-', $studentMailer->Body);
        $this->assertStringContainsString('AI-Powered DevOps &amp; Cloud Engineering', $studentMailer->Body);
        $this->assertStringContainsString('Online (Live Interactive)', $studentMailer->Body);
        $this->assertStringContainsString("What's Next?", $studentMailer->Body);
        $this->assertStringContainsString('Our team will review your registration details.', $studentMailer->Body);
        $this->assertStringContainsString('Important:', $studentMailer->Body);
        $this->assertStringContainsString('Please keep your Registration ID safe for all future communication with KtsTechAi.', $studentMailer->Body);
        $this->assertStringContainsString('https://www.ktstechai.com', $studentMailer->Body);
        $this->assertStringContainsString('info@ktstechai.com', $studentMailer->Body);
        $this->assertStringContainsString('+91 7048993705', $studentMailer->Body);
        $this->assertStringContainsString('Building Skills. Empowering Careers. Creating Opportunities.', $studentMailer->Body);
    }

    public function test_controllers_invoke_phpmailer_on_all_four_submissions(): void
    {
        $mockMailer = Mockery::mock(PhpMailerService::class);
        $mockMailer->shouldReceive('sendEnquiryNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendContactNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendRegistrationNotification')->once()->andReturn(true);
        $mockMailer->shouldReceive('sendStudentRegistrationConfirmation')->once()->andReturn(true);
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
            'enquiry_type' => 'Training Program Enquiry',
            'course' => 'AI & Data Science',
            'preferred_contact_mode' => 'Phone Call',
            'message' => 'Please share batch timing.',
            'captcha' => $code2,
            'website' => '',
        ])->assertRedirect();

        $code3 = $captchaService->generate($session);
        $this->withSession($session->all())->post('/career-transformation', [
            'course' => 'Full Stack Development',
            'preferred_training_mode' => 'Online (Live Interactive)',
            'first_name' => 'Karan',
            'last_name' => 'Verma',
            'mobile' => '7048993705',
            'email' => 'karan@example.com',
            'qualification' => 'BCA / MCA',
            'specialization' => 'Computer Science',
            'college' => 'GL Bajaj',
            'passing_year' => '2025',
            'current_status' => 'Fresher',
            'guardian_name' => 'Rajesh Verma',
            'guardian_relationship' => 'Father',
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

    public function test_consultation_modal_submission_requires_captcha_saves_record_and_invokes_mailer(): void
    {
        $mockMailer = Mockery::mock(PhpMailerService::class);
        $mockMailer->shouldReceive('sendConsultationNotification')->once()->andReturn(true);
        $this->app->instance(PhpMailerService::class, $mockMailer);

        $captchaService = app(CaptchaService::class);
        $session = $this->app['session']->driver();
        $code1 = $captchaService->generate($session);

        // Wrong captcha returns 422 JSON with refresh flag
        $badRes = $this->withSession($session->all())->postJson('/consultations', [
            'full_name' => 'Vikram Sharma',
            'email' => 'vikram@company.com',
            'mobile' => '9876543210',
            'organization' => 'Acme Tech Pvt Ltd',
            'project_type' => 'Custom Software & Web App Development',
            'project_details' => 'We need an internal Laravel workflow automation portal.',
            'estimated_timeline' => '1 - 2 Months',
            'budget_range' => 'INR 1,00,000 - 3,00,000',
            'captcha' => $code1 === 'WRONG' ? 'OTHER' : 'WRONG',
            'website' => '',
        ]);

        $badRes->assertStatus(422)->assertJson(['refresh_captcha' => true]);
        $this->assertDatabaseCount('project_consultations', 0);

        // Valid captcha stores record cleanly while ignoring mass-assignment tampering
        $code2 = $captchaService->generate($session);
        $okRes = $this->withSession($session->all())->postJson('/consultations', [
            'full_name' => 'Vikram Sharma',
            'email' => 'Vikram@Company.com',
            'mobile' => '98765-43210',
            'organization' => 'Acme Tech Pvt Ltd',
            'project_type' => 'Custom Software & Web App Development',
            'project_details' => 'We need an internal Laravel workflow automation portal.',
            'estimated_timeline' => '1 - 2 Months',
            'budget_range' => 'INR 1,00,000 - 3,00,000',
            'status' => 'approved',
            'captcha' => $code2,
            'website' => '',
        ]);

        $okRes->assertStatus(201)->assertJson(['status' => 'ok']);
        $saved = ProjectConsultation::query()->firstOrFail();
        $this->assertSame('Vikram Sharma', $saved->full_name);
        $this->assertSame('vikram@company.com', $saved->email);
        $this->assertSame('9876543210', $saved->mobile);
        $this->assertSame('Acme Tech Pvt Ltd', $saved->organization);
        $this->assertSame('Custom Software & Web App Development', $saved->project_type);
        $this->assertSame('1 - 2 Months', $saved->estimated_timeline);
        $this->assertSame('INR 1,00,000 - 3,00,000', $saved->budget_range);
        $this->assertSame('new', $saved->status);
    }
}
