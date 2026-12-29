@extends('layouts.app')

@section('title', 'Our Services | KtsTechAi')

@section('content')
    <section class="kts-photo-hero kts-services-hero">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <div class="kts-hero-kicker">
                    <span class="kts-accent-slash" aria-hidden="true"></span>
                    <span>OUR SERVICES</span>
                </div>
                <h1 class="kts-photo-hero-title">
                    Technology &amp; <span class="text-lime">Software Services</span><br>
                    Engineered for <span class="text-lime">Modern Growth.</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    End-to-end engineering, mobile apps, cloud modernization, digital marketing, and AI automation tailored for growing organizations.
                </p>
            </div>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-card-grid-3">
                <article id="web-apps" class="kts-surface-card">
                    <span class="kts-tag-pill">Web Engineering</span>
                    <h2 class="kts-modal-title">Custom Software &amp; Web Apps</h2>
                    <p class="kts-text-muted">
                        Fast, responsive, security-audited portals, CRM/ERP dashboards, and SaaS web platforms built with Laravel and modern frontend stacks.
                    </p>
                </article>

                <article id="custom-software" class="kts-surface-card">
                    <span class="kts-tag-pill">Mobile Apps</span>
                    <h2 class="kts-modal-title">Mobile App Development</h2>
                    <p class="kts-text-muted">
                        Android &amp; iOS mobile applications engineered for smooth UX, secure API sync, and high performance.
                    </p>
                </article>

                <article id="cloud-devops" class="kts-surface-card">
                    <span class="kts-tag-pill">Infrastructure</span>
                    <h2 class="kts-modal-title">Cloud &amp; DevOps Solutions</h2>
                    <p class="kts-text-muted">
                        CI/CD automation, containerized deployments, server hardening, monitoring, and zero-downtime cloud migrations.
                    </p>
                </article>

                <article id="automation-ai" class="kts-surface-card">
                    <span class="kts-tag-pill">Intelligent Workflows</span>
                    <h2 class="kts-modal-title">AI Services &amp; Automation</h2>
                    <p class="kts-text-muted">
                        AI chatbots, intelligent document extraction, automated QA pipelines, and data analytics integrations.
                    </p>
                </article>

                <article id="digital-marketing" class="kts-surface-card">
                    <span class="kts-tag-pill">Growth &amp; Brand</span>
                    <h2 class="kts-modal-title">Digital Marketing</h2>
                    <p class="kts-text-muted">
                        SEO, performance campaigns, social growth, and conversion optimization tailored for measurable brand visibility.
                    </p>
                </article>

                <article id="consulting" class="kts-info-card">
                    <span class="kts-tag-pill">Customer Engagement</span>
                    <h2>Have a Project in Mind?</h2>
                    <p>
                        Discuss your technical roadmap with our engineering team and get an actionable delivery plan.
                    </p>
                    <button type="button" class="kts-btn-cta-white" data-open-consultation>Request Consultation &rarr;</button>
                </article>
            </div>
        </div>
    </section>

    @include('partials.consultation-modal')
@endsection
