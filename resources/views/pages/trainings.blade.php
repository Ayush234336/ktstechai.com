@extends('layouts.app')

@section('title', 'Campus Training Programs | KtsTechAi')

@section('content')
    <section class="kts-photo-hero kts-campus-page-hero">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <div class="kts-hero-kicker">
                    <span class="kts-accent-slash" aria-hidden="true"></span>
                    <span>CAMPUS TRAINING</span>
                </div>
                <h1 class="kts-photo-hero-title">
                    Campus Training &amp;<br>
                    <span class="text-lime">Career Programs.</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    Industry-focused hands-on training in AI &amp; GenAI, Full Stack Engineering, AI-Powered Testing, and Six Month Live Projects built for students and freshers.
                </p>
            </div>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-card-grid-2">
                <article class="kts-surface-card">
                    <span class="kts-tag-pill">AI &amp; Analytics Track</span>
                    <h2 class="kts-modal-title">AI-Powered Data Science</h2>
                    <p class="kts-text-muted">
                        Python, SQL, Excel, Power BI, Statistics, Machine Learning, Generative AI &amp; Agentic AI workflows built for modern data &amp; AI roles.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>7 structured modules from Python basics to Agentic AI</span></li>
                        <li><span>&#10004;</span><span>Real-world Sales Dashboard, Customer Segmentation &amp; GenAI projects</span></li>
                        <li><span>&#10004;</span><span>100% job assistance &amp; portfolio guidance</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <a href="{{ route('programs.ai-data-science') }}" class="kts-btn-primary">Explore Curriculum &rarr;</a>
                    </div>
                </article>

                <article class="kts-surface-card">
                    <span class="kts-tag-pill">Engineering Track</span>
                    <h2 class="kts-modal-title">Full Stack Development</h2>
                    <p class="kts-text-muted">
                        Build responsive frontends, Java / Spring Boot &amp; REST APIs, SQL databases, CI/CD DevOps pipelines, and cloud deployments.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>HTML, CSS, JavaScript, Bootstrap &amp; React frontend</span></li>
                        <li><span>&#10004;</span><span>Core/Advanced Java, Spring Boot, REST APIs &amp; MySQL</span></li>
                        <li><span>&#10004;</span><span>E-Commerce, Task Management &amp; Job Portal live projects</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <a href="{{ route('programs.full-stack') }}" class="kts-btn-primary">Explore Curriculum &rarr;</a>
                    </div>
                </article>

                <article class="kts-surface-card">
                    <span class="kts-tag-pill">QA &amp; Automation Track</span>
                    <h2 class="kts-modal-title">AI-Powered Software Testing</h2>
                    <p class="kts-text-muted">
                        Master Manual Testing, Selenium WebDriver, Playwright TypeScript, Postman API Testing, JMeter Performance Testing &amp; GenAI QA automation.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>6 modules covering Manual, Selenium, Playwright &amp; JMeter</span></li>
                        <li><span>&#10004;</span><span>GenAI test generation, AI test assistants &amp; Rovo automation</span></li>
                        <li><span>&#10004;</span><span>E-Commerce, Banking &amp; Performance Testing projects</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <a href="{{ route('programs.ai-testing') }}" class="kts-btn-primary">Explore Curriculum &rarr;</a>
                    </div>
                </article>

                <article class="kts-surface-card">
                    <span class="kts-tag-pill">Campus Live Experience</span>
                    <h2 class="kts-modal-title">Six Month Live Projects &amp; Other IT Trainings</h2>
                    <p class="kts-text-muted">
                        Work directly on 6-month end-to-end live projects or explore specialized tracks in DevOps, Cloud, Python, PHP/Laravel, and BI.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>6-Month Online / Hybrid industry live project program</span></li>
                        <li><span>&#10004;</span><span>DevOps, AWS/Azure Cloud, Python, PHP &amp; Laravel options</span></li>
                        <li><span>&#10004;</span><span>Dedicated campus batch &amp; individual enrollment options</span></li>
                    </ul>
                    <div class="kts-mt-6 kts-btn-row">
                        <a href="{{ route('campus.six-months') }}" class="kts-btn-primary">Six Month Live Projects &rarr;</a>
                        <a href="{{ route('programs.other-it') }}" class="kts-btn-secondary">Other IT Trainings</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
