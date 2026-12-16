@extends('layouts.app')

@section('title', 'Our Services | KtsTechAi')

@section('content')
    <section class="kts-page-hero">
        <div class="kts-container">
            <h1>Technology &amp; Software Services</h1>
            <p>
                End-to-end engineering, cloud modernization, and AI automation tailored for growing organizations.
            </p>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-card-grid-3">
                <article id="web-apps" class="kts-surface-card">
                    <span class="kts-tag-pill">Web Engineering</span>
                    <h2 class="kts-modal-title">Web Application Development</h2>
                    <p class="kts-text-muted">
                        Fast, responsive, security-audited portals, dashboards, and SaaS web platforms built with Laravel and modern frontend stacks.
                    </p>
                </article>

                <article id="custom-software" class="kts-surface-card">
                    <span class="kts-tag-pill">Bespoke Systems</span>
                    <h2 class="kts-modal-title">Custom Software Development</h2>
                    <p class="kts-text-muted">
                        Tailored CRM, ERP, booking, and internal operational tools engineered around your exact business workflows.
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
                    <h2 class="kts-modal-title">Automation &amp; AI Solutions</h2>
                    <p class="kts-text-muted">
                        AI chatbots, intelligent document extraction, automated QA pipelines, and data analytics integrations.
                    </p>
                </article>

                <article id="consulting" class="kts-surface-card">
                    <span class="kts-tag-pill">Advisory</span>
                    <h2 class="kts-modal-title">IT Consulting &amp; Support</h2>
                    <p class="kts-text-muted">
                        Architecture reviews, OWASP security audits, performance tuning, and dedicated technical support retainers.
                    </p>
                </article>

                <article class="kts-info-card">
                    <h2>Have a Project in Mind?</h2>
                    <p>
                        Discuss your technical roadmap with our engineering team and get an actionable delivery plan.
                    </p>
                    <button type="button" class="kts-btn-primary" data-open-enquiry data-course="Web Application Development">Request Consultation</button>
                </article>
            </div>
        </div>
    </section>
@endsection
