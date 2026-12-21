@extends('layouts.app')

@section('title', $program['pageTitle'])

@section('content')
    <!-- Program Hero Banner -->
    <section class="kts-prog-hero kts-prog-hero-{{ $program['heroStyle'] }}">
        <div class="kts-container">
            <div class="kts-prog-hero-inner">
                <span class="kts-prog-yellow-pill">{{ $program['badge'] }}</span>
                <h1 class="kts-prog-title">
                    {{ $program['titleMain'] }}
                    <span class="text-cyan">{{ $program['titleHighlight'] }}</span>
                </h1>
                <p class="kts-prog-subtitle">{{ $program['subtitle'] }}</p>

                <div class="kts-prog-chips">
                    @foreach ($program['chips'] as $chip)
                        <span class="kts-prog-chip">{{ $chip }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 5-Item Highlights Strip -->
    <section class="kts-prog-strip-wrap">
        <div class="kts-container">
            <div class="kts-prog-strip">
                <div class="kts-prog-strip-item">
                    <span class="kts-strip-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg>
                    </span>
                    <span>Industry-Relevant Curriculum</span>
                </div>
                <div class="kts-prog-strip-item">
                    <span class="kts-strip-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/></svg>
                    </span>
                    <span>Hands-on Training</span>
                </div>
                <div class="kts-prog-strip-item">
                    <span class="kts-strip-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                    </span>
                    <span>Expert Mentorship</span>
                </div>
                <div class="kts-prog-strip-item">
                    <span class="kts-strip-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                    </span>
                    <span>Real-World Projects</span>
                </div>
                <div class="kts-prog-strip-item">
                    <span class="kts-strip-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg>
                    </span>
                    <span>100% Job Assistance</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Overview & Learning Objectives -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-card-grid-2">
                <article class="kts-prog-info-box kts-info-mint">
                    <div class="kts-prog-box-head">
                        <span class="kts-box-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>
                        </span>
                        <h2>Course Overview</h2>
                    </div>
                    <p>{{ $program['overview'] }}</p>
                </article>

                <article class="kts-prog-info-box kts-info-mint">
                    <div class="kts-prog-box-head">
                        <span class="kts-box-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="#085D66"/></svg>
                        </span>
                        <h2>Learning Objectives</h2>
                    </div>
                    <ul class="kts-check-list kts-check-green">
                        @foreach ($program['objectives'] as $obj)
                            <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $obj }}</span></li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- Course Curriculum -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-section-heading-wrap">
                <div class="kts-ribbon-heading-row">
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                    <h2 class="kts-ribbon-heading">Course Curriculum</h2>
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                </div>
            </div>

            <div class="kts-modules-grid kts-modules-count-{{ count($program['modules']) }}">
                @foreach ($program['modules'] as $mod)
                    <article class="kts-module-card kts-mod-{{ $mod['tone'] }}">
                        <div class="kts-module-badge-icon" aria-hidden="true">
                            <span>{{ strtoupper(substr($mod['icon'], 0, 2)) }}</span>
                        </div>
                        <span class="kts-module-num">{{ $mod['num'] }}</span>
                        <h3>{{ $mod['title'] }}</h3>
                        <p>{{ $mod['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Hands-on Real-World Projects -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-subsection-pill kts-mb-4">
                <span class="kts-subsection-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </span>
                <h2>Hands-on Real-World Projects</h2>
            </div>

            <div class="kts-card-grid-3">
                @foreach ($program['projects'] as $proj)
                    <article class="kts-project-card">
                        <div class="kts-project-icon" aria-hidden="true">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="1.9"><rect x="3" y="4" width="18" height="14" rx="2"/><line x1="8" y1="20" x2="16" y2="20"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="13" y2="14"/></svg>
                        </div>
                        <div>
                            <h3>{{ $proj['title'] }}</h3>
                            <p>{{ $proj['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Career Opportunities -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-subsection-pill kts-mb-4">
                <span class="kts-subsection-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
                <h2>Career Opportunities</h2>
            </div>

            <div class="kts-career-strip">
                @foreach ($program['careers'] as $role)
                    <div class="kts-career-role">
                        <span class="kts-career-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.3 3.6-6 8-6s8 2.7 8 6"/></svg>
                        </span>
                        <span>{{ $role['title'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="kts-prog-cta-row">
                <a href="{{ route('career.registration', ['program' => $program['titleMain'].' '.$program['titleHighlight']]) }}" class="kts-btn-career">
                    <span>Register for {{ $program['titleMain'].' '.$program['titleHighlight'] }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <button type="button" class="kts-btn-secondary" data-open-enquiry data-course="{{ $program['titleMain'].' '.$program['titleHighlight'] }}">
                    Enquire Now
                </button>
            </div>
        </div>
    </section>
@endsection
