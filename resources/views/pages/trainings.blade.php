@extends('layouts.app')

@section('title', 'Training Programs | KtsTechAi')

@section('content')
    <section class="kts-page-hero">
        <div class="kts-container">
            <h1>Industry-Focused Training Programs</h1>
            <p>
                Master in-demand engineering, data, testing, and AI skills through structured hands-on cohorts and real-world deployment projects.
            </p>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-card-grid-2">
                <article id="data-science" class="kts-surface-card">
                    <span class="kts-tag-pill">AI &amp; Analytics Track</span>
                    <h2 class="kts-modal-title">Data Science with AI</h2>
                    <p class="kts-text-muted">
                        Python, SQL, Excel, Power BI, Statistics, Machine Learning, Generative AI &amp; Agentic AI workflows built for modern data roles.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>Python programming, NumPy, Pandas &amp; exploratory data analysis</span></li>
                        <li><span>&#10004;</span><span>Interactive business dashboards with SQL &amp; Power BI</span></li>
                        <li><span>&#10004;</span><span>Supervised/Unsupervised ML, LLM integrations &amp; RAG pipelines</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <button type="button" class="kts-btn-primary" data-open-enquiry data-course="Data Science with AI">Enquire for This Program</button>
                    </div>
                </article>

                <article id="full-stack" class="kts-surface-card">
                    <span class="kts-tag-pill">Engineering Track</span>
                    <h2 class="kts-modal-title">Full Stack Development</h2>
                    <p class="kts-text-muted">
                        Build end-to-end scalable web applications from responsive frontend UI to secure RESTful backends and cloud deployment.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>HTML5, CSS3, modern JavaScript (ES6+), React &amp; component architecture</span></li>
                        <li><span>&#10004;</span><span>Backend API engineering, authentication, and SQL/NoSQL modeling</span></li>
                        <li><span>&#10004;</span><span>Git version control, CI/CD, security hardening &amp; deployment</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <button type="button" class="kts-btn-primary" data-open-enquiry data-course="Full Stack Development">Enquire for This Program</button>
                    </div>
                </article>

                <article id="php-laravel" class="kts-surface-card">
                    <span class="kts-tag-pill">Backend Specialization</span>
                    <h2 class="kts-modal-title">PHP &amp; Laravel Development</h2>
                    <p class="kts-text-muted">
                        Deep-dive into modern PHP 8+ and Laravel architecture for enterprise web portals, SaaS products, and secure APIs.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>Modern PHP OOP, Composer packages, SOLID principles &amp; MVC</span></li>
                        <li><span>&#10004;</span><span>Laravel Eloquent ORM, Blade, FormRequests, Policies &amp; Sanctum</span></li>
                        <li><span>&#10004;</span><span>CSRF/XSS/SQLi defense, queues, automated PHPUnit testing</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <button type="button" class="kts-btn-primary" data-open-enquiry data-course="PHP & Laravel Development">Enquire for This Program</button>
                    </div>
                </article>

                <article id="testing-other" class="kts-surface-card">
                    <span class="kts-tag-pill">QA &amp; Automation Track</span>
                    <h2 class="kts-modal-title">AI-Powered Software Testing &amp; Other IT Trainings</h2>
                    <p class="kts-text-muted">
                        Comprehensive manual and next-gen automated quality engineering powered by Playwright, Selenium, Postman, JMeter, and AI assistants.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>Manual Testing fundamentals, SDLC/STLC, test plans &amp; Jira</span></li>
                        <li><span>&#10004;</span><span>API Testing with Postman &amp; Performance Testing with JMeter</span></li>
                        <li><span>&#10004;</span><span>Selenium, Playwright with TypeScript, GitHub Copilot Agents &amp; Self-Healing Tests</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <button type="button" class="kts-btn-primary" data-open-enquiry data-course="AI-Powered Software Testing">Enquire for This Program</button>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
