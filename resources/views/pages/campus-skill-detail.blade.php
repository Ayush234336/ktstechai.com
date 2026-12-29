@extends('layouts.app')

@section('title', $program['pageTitle'])

@section('content')
    <!-- Hero Banner -->
    <section class="kts-photo-hero {{ $program['heroClass'] }}">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <h1 class="kts-photo-hero-title">
                    @if (! empty($program['titleLines']))
                        @foreach ($program['titleLines'] as $line)
                            @if ($line['highlight'])
                                <span class="text-lime">{{ $line['text'] }}</span>
                            @else
                                {{ $line['text'] }}<br>
                            @endif
                        @endforeach
                    @else
                        {{ $program['titleMain'] }}<br>
                        <span class="text-lime">{{ $program['titleHighlight'] }}</span>
                    @endif
                </h1>
                <p class="kts-photo-hero-sub">{{ $program['subtitle'] }}</p>

                <div class="kts-hero-actions">
                    <button type="button" class="kts-btn-lime-cta" data-open-enquiry data-course="{{ $program['ctaCourse'] }}">
                        <span>Enquiry Now</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="kts-section kts-section-tight">
        <div class="kts-container kts-landing-stack">
            <!-- Faculty 3-Card Header Variant -->
            @if (! empty($program['topThreeCards']))
                <div class="kts-card-grid-3">
                    <article class="kts-summary-box">
                        <div class="kts-prog-box-head">
                            <span class="kts-inline-icon-green" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'target'])
                            </span>
                            <h2>Program Objective</h2>
                        </div>
                        <p>{{ $program['topThreeCards']['objective'] }}</p>
                    </article>

                    <article class="kts-summary-box">
                        <div class="kts-prog-box-head">
                            <span class="kts-inline-icon-green" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'badge'])
                            </span>
                            <h2>Key Highlights</h2>
                        </div>
                        <ul class="kts-check-list kts-check-green">
                            @foreach ($program['topThreeCards']['highlights'] as $item)
                                <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="kts-summary-box">
                        <div class="kts-prog-box-head">
                            <span class="kts-inline-icon-green" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'calendar'])
                            </span>
                            <h2>Program Duration</h2>
                        </div>
                        <div class="kts-faculty-dur-grid">
                            @foreach ($program['topThreeCards']['durationGrid'] as $stat)
                                <div class="kts-faculty-dur-item">
                                    <span class="kts-inline-icon-green" aria-hidden="true">
                                        @include('partials.kts-program-icon', ['name' => $stat['icon']])
                                    </span>
                                    <div>
                                        <span class="kts-stat-lbl">{{ $stat['label'] }}</span>
                                        <strong>{{ $stat['value'] }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </div>
            @endif

            <!-- Glance Cards Variant -->
            @if (! empty($program['glanceCards']))
                <div>
                    <div class="kts-section-bar-head">
                        <span class="kts-inline-title-with-icon">
                            <span class="kts-inline-icon-green" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'cap'])
                            </span>
                            <h2>{{ $program['glanceTitle'] }}</h2>
                        </span>
                        <span class="kts-section-line" aria-hidden="true"></span>
                    </div>

                    <div class="kts-glance-grid kts-glance-count-{{ count($program['glanceCards']) }}">
                        @foreach ($program['glanceCards'] as $card)
                            <article class="kts-glance-mini-card kts-card-{{ $card['tone'] }}">
                                <span class="kts-glance-mini-icon" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $card['icon']])
                                </span>
                                <div>
                                    <span class="kts-stat-lbl">{{ $card['label'] }}</span>
                                    <strong>{{ $card['value'] }}</strong>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if (! empty($program['durationBar']))
                        <div class="kts-duration-strip">
                            <div class="kts-duration-lead">
                                <span class="kts-inline-icon-green" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => 'clock'])
                                </span>
                                <strong>Program Duration</strong>
                            </div>
                            @foreach ($program['durationBar'] as $lbl => $val)
                                <div class="kts-duration-cell">
                                    <span class="kts-inline-icon-green" aria-hidden="true">
                                        @include('partials.kts-program-icon', ['name' => $loop->last ? 'users' : 'calendar'])
                                    </span>
                                    <div>
                                        <span class="kts-stat-lbl">{{ $lbl }}</span>
                                        <strong>{{ $val }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <!-- Optional Summary Cards (Objective + Who Should Attend) -->
            @if (! empty($program['summaryCards']))
                <div class="kts-card-grid-2">
                    @foreach ($program['summaryCards'] as $box)
                        <article class="kts-summary-box">
                            <div class="kts-prog-box-head">
                                <span class="kts-inline-icon-green" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $box['icon']])
                                </span>
                                <h2>{{ $box['title'] }}</h2>
                            </div>
                            @if ($box['type'] === 'text')
                                <p>{{ $box['text'] }}</p>
                            @else
                                <ul class="kts-check-list kts-check-green">
                                    @foreach ($box['bullets'] as $item)
                                        <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $item }}</span></li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            <!-- Plan / Curriculum Section -->
            <div>
                <div class="kts-section-bar-head">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => $program['planIcon'] ?? 'calendar'])
                        </span>
                        <h2>{{ $program['planHeading'] }}</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                @if (($program['planMode'] ?? '') === 'weeks')
                    <div class="kts-card-grid-2">
                        @foreach ($program['weeks'] as $week)
                            <article class="kts-week-card">
                                <div class="kts-week-head kts-week-{{ $week['tone'] }}">
                                    <span class="kts-week-pill">{{ $week['pill'] }}</span>
                                    <h3>{{ $week['title'] }}</h3>
                                </div>
                                <ul class="kts-week-bullets">
                                    @foreach ($week['bullets'] as $bullet)
                                        <li>{{ $bullet }}</li>
                                    @endforeach
                                </ul>
                            </article>
                        @endforeach
                    </div>
                @elseif (($program['planMode'] ?? '') === 'modules')
                    @php
                        $cols = $program['moduleColumns'] ?? 4;
                        $planGridClass = $cols === '3-2'
                            ? 'kts-skill-modules-3-2'
                            : 'kts-skill-modules-grid kts-skill-cols-'.$cols;
                    @endphp
                    <div class="{{ $planGridClass }}">
                        @foreach ($program['modules'] as $mod)
                            <article class="kts-skill-mod-card kts-card-{{ $mod['tone'] }}">
                                <div class="kts-skill-mod-top">
                                    <span class="kts-skill-mod-icon" aria-hidden="true">
                                        @include('partials.kts-program-icon', ['name' => $mod['icon']])
                                    </span>
                                    <div>
                                        <span class="kts-skill-mod-num">{{ $mod['num'] }}</span>
                                        <h3>{{ $mod['title'] }}</h3>
                                    </div>
                                </div>

                                @if (! empty($mod['hours']) && ($mod['hoursPos'] ?? 'top') === 'top')
                                    <div class="kts-skill-hours-wrap">
                                        <span class="kts-skill-hours-pill">{{ $mod['hours'] }}</span>
                                    </div>
                                @endif

                                <ul class="kts-skill-mod-bullets">
                                    @foreach ($mod['bullets'] as $bullet)
                                        <li>{{ $bullet }}</li>
                                    @endforeach
                                </ul>

                                @if (! empty($mod['hours']) && ($mod['hoursPos'] ?? 'top') === 'bottom')
                                    <div class="kts-skill-hours-bottom">
                                        <span class="kts-skill-hours-pill">
                                            @include('partials.kts-program-icon', ['name' => 'clock'])
                                            <span>{{ $mod['hours'] }}</span>
                                        </span>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Bottom Section: Split 2-Cards or Full-Width Banner -->
            @if (($program['bottomMode'] ?? '') === 'split')
                <div class="kts-card-grid-2">
                    <article class="kts-bottom-split-card kts-bottom-{{ $program['bottomLeft']['tone'] }}">
                        <div class="kts-bottom-split-head">
                            <span class="kts-bottom-split-icon" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => $program['bottomLeft']['icon']])
                            </span>
                            <h2>{{ $program['bottomLeft']['title'] }}</h2>
                        </div>
                        <ul class="kts-check-list kts-check-green kts-bottom-split-list">
                            @foreach ($program['bottomLeft']['bullets'] as $bullet)
                                <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $bullet }}</span></li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="kts-bottom-split-card kts-bottom-{{ $program['bottomRight']['tone'] }}">
                        <div class="kts-bottom-split-head">
                            <span class="kts-bottom-split-icon" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => $program['bottomRight']['icon']])
                            </span>
                            <h2>{{ $program['bottomRight']['title'] }}</h2>
                        </div>
                        <ul class="kts-check-list kts-check-green kts-bottom-split-list">
                            @foreach ($program['bottomRight']['bullets'] as $bullet)
                                <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $bullet }}</span></li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            @elseif (($program['bottomMode'] ?? '') === 'banner' && ! empty($program['outcomesBanner']))
                <div class="kts-outcomes-banner">
                    <div class="kts-outcomes-lead">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'target'])
                        </span>
                        <h2>{{ $program['outcomesBanner']['title'] }}</h2>
                    </div>
                    <ul class="kts-check-list kts-check-green kts-outcomes-list">
                        @foreach ($program['outcomesBanner']['bullets'] as $bullet)
                            <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>{{ $bullet }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
@endsection
