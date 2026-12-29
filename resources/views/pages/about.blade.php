@extends('layouts.app')

@section('title', 'About Us | KtsTechAi')

@section('content')
    <!-- Hero Banner -->
    <section class="kts-photo-hero kts-about-hero kts-about-hero-v2">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <div class="kts-hero-kicker kts-hero-kicker-plain">
                    <span>About KtsTechAi</span>
                </div>
                <h1 class="kts-photo-hero-title">
                    Technology That Builds Skills.<br>
                    <span class="text-lime">Solutions That Move Business Forward.</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    KtsTechAi is a technology and skilling organization focused on building industry-ready talent and delivering practical, real-world learning experiences.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Story & What Sets Us Apart Split Card -->
    <section class="kts-section kts-section-white kts-about-intro-section">
        <div class="kts-container">
            <div class="kts-about-story-split">
                <div class="kts-about-story-col">
                    <h2 class="kts-about-split-heading">
                        <span class="kts-about-circle-badge" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'target'])
                        </span>
                        <span>Our Story</span>
                    </h2>
                    <p class="kts-about-prose">
                        Founded with a vision to bridge the gap between academic learning and industry needs, KtsTechAi has been enabling learners and professionals to build future-ready skills through practical, hands-on training.
                    </p>
                </div>

                <div class="kts-about-story-col kts-about-apart-col">
                    <h2 class="kts-about-split-heading">
                        <span class="kts-about-circle-badge" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'badge'])
                        </span>
                        <span>What Sets Us Apart</span>
                    </h2>
                    <ul class="kts-apart-list">
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Industry-aligned and practical learning programs</span>
                        </li>
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Real-world projects and hands-on experience</span>
                        </li>
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Experienced mentors with industry expertise</span>
                        </li>
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Focus on career growth and long-term skill development</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Learning & Technology Focus -->
    <section class="kts-section kts-section-white kts-section-compact">
        <div class="kts-container">
            <div class="kts-section-bar-head kts-about-bar-head">
                <span class="kts-about-lead-title">
                    <span class="kts-about-lead-icon" aria-hidden="true">
                        @include('partials.kts-program-icon', ['name' => 'layers'])
                    </span>
                    <h2>Our Learning &amp; Technology Focus</h2>
                </span>
                <span class="kts-section-line kts-about-section-line" aria-hidden="true"></span>
            </div>

            @php
                $aboutFocusCards = [
                    [
                        'title' => 'AI & Generative AI',
                        'desc' => 'Build real-world applications using GenAI, LLMs and AI tools.',
                        'card_class' => 'kts-card-mint',
                        'tile_class' => 'kts-focus-tile-green',
                        'btn_class' => 'kts-btn-explore-green',
                        'icon' => 'ai',
                        'url' => route('campus.generative-ai'),
                    ],
                    [
                        'title' => 'Data Science',
                        'desc' => 'Learn data analysis, visualization, machine learning and AI applications.',
                        'card_class' => 'kts-card-sky',
                        'tile_class' => 'kts-focus-tile-blue',
                        'btn_class' => 'kts-btn-explore-blue',
                        'icon' => 'bars',
                        'url' => route('programs.ai-data-science'),
                    ],
                    [
                        'title' => 'Full Stack Development',
                        'desc' => 'Build end-to-end, scalable and modern web applications.',
                        'card_class' => 'kts-card-cream',
                        'tile_class' => 'kts-focus-tile-amber',
                        'btn_class' => 'kts-btn-explore-gold',
                        'icon' => 'code',
                        'url' => route('programs.full-stack'),
                    ],
                    [
                        'title' => 'AI-Powered Software Testing',
                        'desc' => 'Use AI and automation to deliver high-quality, reliable software.',
                        'card_class' => 'kts-card-lavender',
                        'tile_class' => 'kts-focus-tile-purple',
                        'btn_class' => 'kts-btn-explore-purple',
                        'icon' => 'gear-check',
                        'url' => route('programs.ai-testing'),
                    ],
                    [
                        'title' => 'Digital Solutions',
                        'desc' => 'Web platforms, automation workflows and cloud solutions.',
                        'card_class' => 'kts-card-cyan',
                        'tile_class' => 'kts-focus-tile-cyan',
                        'btn_class' => 'kts-btn-explore-cyan',
                        'icon' => 'layers',
                        'url' => route('services'),
                    ],
                    [
                        'title' => 'AI-Powered DevOps & Cloud Engineering',
                        'desc' => 'Learn DevOps, CI/CD, Docker, Kubernetes, Terraform and cloud deployment with AI.',
                        'card_class' => 'kts-card-lavender',
                        'tile_class' => 'kts-focus-tile-indigo',
                        'btn_class' => 'kts-btn-explore-purple',
                        'icon' => 'infinity',
                        'url' => route('programs.devops-cloud'),
                    ],
                ];
            @endphp

            <div class="kts-about-focus-6">
                @foreach ($aboutFocusCards as $card)
                    <article class="kts-about-focus-card {{ $card['card_class'] }}">
                        <span class="kts-focus-icon-tile {{ $card['tile_class'] }}" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => $card['icon']])
                        </span>
                        <h3>{{ $card['title'] }}</h3>
                        <p>{{ $card['desc'] }}</p>
                        <a href="{{ $card['url'] }}" class="kts-btn-explore {{ $card['btn_class'] }}">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Our Approach -->
    <section class="kts-section kts-section-white kts-section-compact kts-about-approach-section">
        <div class="kts-container">
            <div class="kts-section-bar-head kts-about-bar-head">
                <span class="kts-about-lead-title">
                    <span class="kts-about-lead-icon" aria-hidden="true">
                        @include('partials.kts-program-icon', ['name' => 'users'])
                    </span>
                    <h2>Our Approach</h2>
                </span>
                <span class="kts-section-line kts-about-section-line" aria-hidden="true"></span>
            </div>

            @php
                $approachSteps = [
                    [
                        'title' => 'Learn',
                        'desc' => 'Build strong foundations with industry-relevant concepts.',
                        'card_class' => 'kts-card-mint',
                        'icon_class' => 'kts-approach-v2-teal',
                        'icon' => 'cap',
                    ],
                    [
                        'title' => 'Build',
                        'desc' => 'Gain practical experience through hands-on projects.',
                        'card_class' => 'kts-card-sky',
                        'icon_class' => 'kts-approach-v2-teal',
                        'icon' => 'laptop-code',
                    ],
                    [
                        'title' => 'Review',
                        'desc' => 'Get expert feedback and improve continuously.',
                        'card_class' => 'kts-card-cream',
                        'icon_class' => 'kts-approach-v2-green',
                        'icon' => 'checklist',
                    ],
                    [
                        'title' => 'Grow',
                        'desc' => 'Develop job-ready skills and take the next step in your career.',
                        'card_class' => 'kts-card-lavender',
                        'icon_class' => 'kts-approach-v2-teal',
                        'icon' => 'bars',
                    ],
                ];
            @endphp

            <div class="kts-approach-flow-v2">
                @foreach ($approachSteps as $step)
                    <div class="kts-approach-card-v2 {{ $step['card_class'] }}">
                        <span class="kts-approach-v2-icon {{ $step['icon_class'] }}" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => $step['icon']])
                        </span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['desc'] }}</p>
                    </div>
                    @if (! $loop->last)
                        <div class="kts-approach-chevron-badge" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection
