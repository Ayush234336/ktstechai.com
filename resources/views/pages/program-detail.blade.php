@extends('layouts.app')

@section('title', $program['pageTitle'])

@section('content')
    <!-- Program Hero Banner -->
    <section class="kts-prog-hero kts-prog-hero-{{ $program['heroStyle'] }}">
        <div class="kts-container">
            <div class="kts-prog-hero-inner">
                @if (! empty($program['badge']))
                    <span class="kts-prog-yellow-pill">{{ $program['badge'] }}</span>
                @endif
                <h1 class="kts-prog-title">
                    {{ $program['titleMain'] }}@if (! empty($program['titleBreak']))<br>@endif
                    <span class="{{ $program['heroHighlightClass'] ?? 'text-cyan' }}">{{ $program['titleHighlight'] }}</span>
                </h1>
                @if (! empty($program['heroUnderline']))
                    <div class="kts-hero-lime-rule" aria-hidden="true"></div>
                @endif
                <p class="kts-prog-subtitle">
                    {{ $program['subtitle'] }}@if (! empty($program['subtitleHighlight'])) <strong class="text-lime">{{ $program['subtitleHighlight'] }}</strong>@endif
                </p>

                @if (! empty($program['heroActions']))
                    <div class="kts-hero-actions">
                        <a href="#curriculum" class="kts-btn-lime-cta">
                            <span>Explore Curriculum</span>
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                        <button type="button" class="kts-btn-prog-outline" data-open-enquiry data-course="{{ $program['titleMain'].' '.$program['titleHighlight'] }}">
                            Enquire Now
                        </button>
                    </div>
                @elseif (! empty($program['heroChips']))
                    <div class="kts-hero-pill-row {{ ($program['heroChipsLayout'] ?? 'inline') === 'stacked' ? 'kts-hero-pill-row-stacked' : '' }}">
                        @foreach ($program['heroChips'] as $chipItem)
                            <span class="kts-hero-pill-chip {{ ($program['heroChipsLayout'] ?? 'inline') === 'stacked' ? 'kts-hero-pill-stacked' : '' }}">
                                <span class="kts-hero-pill-icon kts-pill-tone-{{ $chipItem['tone'] ?? 'none' }}" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $chipItem['icon']])
                                </span>
                                @if (! empty($chipItem['line1']))
                                    <span class="kts-hero-pill-lines">
                                        <span>{{ $chipItem['line1'] }}</span>
                                        <span>{{ $chipItem['line2'] }}</span>
                                    </span>
                                @else
                                    <span>{{ $chipItem['label'] }}</span>
                                @endif
                            </span>
                        @endforeach
                    </div>
                @elseif (! empty($program['chips']))
                    <div class="kts-prog-chips">
                        @foreach ($program['chips'] as $chip)
                            <span class="kts-prog-chip">{{ $chip }}</span>
                        @endforeach
                    </div>
                @endif

                @if (! empty($program['heroHighlights']))
                    <div class="kts-hero-in-highlights {{ ! empty($program['heroHighlightDivider']) ? 'kts-hero-in-highlights-lined' : '' }} {{ count($program['heroHighlights']) === 4 ? 'kts-hero-in-hl-4' : 'kts-hero-in-hl-5' }}">
                        @foreach ($program['heroHighlights'] as $hl)
                            <div class="kts-hero-hl-item">
                                <span class="kts-hero-hl-icon" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $hl['icon']])
                                </span>
                                <span class="kts-hero-hl-label">
                                    <span>{{ $hl['line1'] }}</span>
                                    <span>{{ $hl['line2'] }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if (empty($program['hideFloatingStrip']))
        <!-- 5-Item Highlights Strip -->
        @php
            $stripItems = $program['stripItems'] ?? [
                ['label' => 'Industry-Relevant Curriculum', 'icon' => 'cap'],
                ['label' => 'Hands-on Training', 'icon' => 'laptop'],
                ['label' => 'Expert Mentorship', 'icon' => 'users'],
                ['label' => 'Real-World Projects', 'icon' => 'medal'],
                ['label' => '100% Job Assistance', 'icon' => 'trend'],
            ];
        @endphp
        <section class="kts-prog-strip-wrap">
            <div class="kts-container">
                <div class="kts-prog-strip">
                    @foreach ($stripItems as $strip)
                        <div class="kts-prog-strip-item">
                            <span class="kts-strip-icon" aria-hidden="true">
                                @switch($strip['icon'])
                                    @case('cap')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg>
                                        @break
                                    @case('laptop')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/></svg>
                                        @break
                                    @case('users')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                        @break
                                    @case('cloud')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>
                                        @break
                                    @case('briefcase')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                        @break
                                    @case('ai')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M20 9h3m-3 6h3M1 9h3m-3 6h3"/></svg>
                                        @break
                                    @case('medal')
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                                        @break
                                    @default
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg>
                                @endswitch
                            </span>
                            <span>{{ $strip['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
    <section id="curriculum" class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-section-heading-wrap">
                <div class="kts-ribbon-heading-row">
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                    <h2 class="kts-ribbon-heading">Course Curriculum</h2>
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                </div>
                @if (! empty($program['curriculumSubtitle']))
                    <p class="kts-section-sub">{{ $program['curriculumSubtitle'] }}</p>
                @endif
            </div>

            @php
                $moduleGridClass = ($program['curriculumLayout'] ?? '') === '4-3'
                    ? 'kts-modules-grid kts-modules-grid-4-3'
                    : 'kts-modules-grid kts-modules-count-'.count($program['modules']);
            @endphp
            <div class="{{ $moduleGridClass }}">
                @foreach ($program['modules'] as $mod)
                    <article class="kts-module-card kts-mod-{{ $mod['tone'] }}">
                        <div class="kts-module-badge-icon" aria-hidden="true">
                            @switch($mod['icon'])
                                @case('devops-linux')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0891B2" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><polyline points="8 10 10 12 8 14"/><line x1="12" y1="14" x2="16" y2="14"/></svg>
                                    @break
                                @case('git')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2"><circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="8" r="2.5"/><circle cx="6" cy="18" r="2.5"/><line x1="6" y1="8.5" x2="6" y2="15.5"/><path d="M18 10.5c0 3.5-12 1-12 5"/></svg>
                                    @break
                                @case('jenkins')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0284C7" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M8 12l2.5 2.5L16 9"/></svg>
                                    @break
                                @case('docker-k8s')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2"><rect x="4" y="9" width="4" height="4"/><rect x="10" y="9" width="4" height="4"/><rect x="10" y="4" width="4" height="4"/><path d="M2 14h18a3 3 0 0 1-3 5H6a4 4 0 0 1-4-4v-1z"/></svg>
                                    @break
                                @case('terraform')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2"><polygon points="3 5 9 8.5 9 15 3 11.5"/><polygon points="10.5 9 16.5 12.5 16.5 19 10.5 15.5"/><polygon points="18 5 22 7.5 22 14 18 11.5"/></svg>
                                    @break
                                @case('aws-azure')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="2"><path d="M17.5 19H9a5 5 0 1 1 .9-9.9 6 6 0 0 1 11.6 2A4 4 0 0 1 17.5 19z"/></svg>
                                    @break
                                @case('aiops')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><polyline points="7 13 10 10 13 12 17 8"/></svg>
                                    @break
                                @case('python')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M11.9 2C7.4 2 7.7 3.9 7.7 3.9v2h4.3v.6H6S2 6.1 2 11.7s3.4 5.4 3.4 5.4h1.9v-2.6s-.1-3.4 3.3-3.4h4.2s3.2.1 3.2-3.1V4.8S18.5 2 11.9 2z" fill="#2563EB"/><path d="M12.1 22c4.5 0 4.2-1.9 4.2-1.9v-2h-4.3v-.6h6s4 .4 4-5.2-3.4-5.4-3.4-5.4h-1.9v2.6s.1 3.4-3.3 3.4H9.2s-3.2-.1-3.2 3.1v3.2S5.5 22 12.1 22z" fill="#EAB308"/></svg>
                                    @break
                                @case('cubes')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2"><polygon points="12 2 20 6.5 20 15.5 12 20 4 15.5 4 6.5"/><polyline points="4 6.5 12 11 20 6.5"/><line x1="12" y1="11" x2="12" y2="20"/></svg>
                                    @break
                                @case('libs')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    @break
                                @case('api-cloud')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0284C7" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/><polyline points="10 13 12 15 16 11"/></svg>
                                    @break
                                @case('automation')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/></svg>
                                    @break
                                @case('ai-chip')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0891B2" stroke-width="2"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M20 9h3m-3 6h3M1 9h3m-3 6h3"/></svg>
                                    @break
                                @case('rag')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5"/><path d="M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3"/></svg>
                                    @break
                                @default
                                    <span>{{ strtoupper(substr($mod['icon'], 0, 2)) }}</span>
                            @endswitch
                        </div>
                        @if ($mod['num'] !== '')
                            <span class="kts-module-num">{{ $mod['num'] }}</span>
                        @endif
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
            @if (! empty($program['projectsSubtitle']))
                <div class="kts-section-heading-wrap">
                    <div class="kts-ribbon-heading-row">
                        <span class="kts-ribbon-wing" aria-hidden="true"></span>
                        <h2 class="kts-ribbon-heading">Hands-on Real-World Projects</h2>
                        <span class="kts-ribbon-wing" aria-hidden="true"></span>
                    </div>
                    <p class="kts-section-sub">{{ $program['projectsSubtitle'] }}</p>
                </div>
            @else
                <div class="kts-subsection-pill kts-mb-4">
                    <span class="kts-subsection-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    </span>
                    <h2>Hands-on Real-World Projects</h2>
                </div>
            @endif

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
            @if (! empty($program['careersSubtitle']))
                <div class="kts-section-heading-wrap">
                    <div class="kts-ribbon-heading-row">
                        <span class="kts-ribbon-wing" aria-hidden="true"></span>
                        <h2 class="kts-ribbon-heading">Career Opportunities</h2>
                        <span class="kts-ribbon-wing" aria-hidden="true"></span>
                    </div>
                    <p class="kts-section-sub">{{ $program['careersSubtitle'] }}</p>
                </div>
            @else
                <div class="kts-subsection-pill kts-mb-4">
                    <span class="kts-subsection-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    </span>
                    <h2>Career Opportunities</h2>
                </div>
            @endif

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

            @if (! empty($program['ctaBanner']))
                <div class="kts-prog-cta-banner">
                    <h2>{{ $program['ctaBanner']['title'] }}</h2>
                    <p>{{ $program['ctaBanner']['desc'] }}</p>
                    <div class="kts-prog-cta-banner-actions">
                        <a href="{{ route('career.registration', ['program' => $program['titleMain'].' '.$program['titleHighlight']]) }}" class="kts-btn-lime-cta">
                            <span>{{ $program['ctaBanner']['buttonText'] }}</span>
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                        <button type="button" class="kts-btn-prog-outline" data-open-enquiry data-course="{{ $program['titleMain'].' '.$program['titleHighlight'] }}">
                            Enquire Now
                        </button>
                    </div>
                </div>
            @else
                <div class="kts-prog-cta-row">
                    <a href="{{ route('career.registration', ['program' => $program['titleMain'].' '.$program['titleHighlight']]) }}" class="kts-btn-career">
                        <span>Register for Career Transformation </span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <button type="button" class="kts-btn-secondary" data-open-enquiry data-course="{{ $program['titleMain'].' '.$program['titleHighlight'] }}">
                        Enquire Now
                    </button>
                </div>
            @endif
        </div>
    </section>
@endsection
