@extends('layouts.app')

@section('title', 'Student Registration Details - ' . $registration->full_name . ' | KtsTechAi')

@section('content')
    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-record-actions">
                <a href="{{ route('career.registration') }}" class="kts-btn-secondary">
                    &larr; Back to Registration
                </a>
                <div class="kts-btn-row">
                    <button type="button" class="kts-btn-secondary" data-print-record>
                        Print Record
                    </button>
                    <a href="{{ $downloadUrl }}" class="kts-btn-career">
                        <span>Download PDF</span>
                        <span aria-hidden="true">&darr;</span>
                    </a>
                </div>
            </div>

            <article class="kts-record-sheet">
                <header class="kts-record-head">
                    <div class="kts-brand-wordmark">
                        <span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span>
                    </div>
                    <div class="kts-record-head-right">
                        <strong>CAREER TRANSFORMATION PROGRAM</strong>
                        <span>Student Registration Record</span>
                    </div>
                </header>

                <div class="kts-record-banner">
                    STUDENT REGISTRATION DETAILS
                </div>

                @if ($photoUrl !== null)
                    <div class="kts-record-photo-strip">
                        <img src="{{ $photoUrl }}" alt="{{ $registration->full_name }} Photo" class="kts-record-photo-img">
                        <div>
                            <strong>{{ $registration->full_name }}</strong>
                            <span>{{ $record['selected_program'] }}</span>
                        </div>
                    </div>
                @endif

                <table class="kts-record-table">
                    <tbody>
                        <tr>
                            <th>Registration ID</th>
                            <td>{{ $record['reference_code'] }}</td>
                        </tr>
                        <tr>
                            <th>Submission Date</th>
                            <td>{{ $record['submission_date'] }}</td>
                        </tr>
                        <tr>
                            <th>Selected Program</th>
                            <td>{{ $record['selected_program'] }}</td>
                        </tr>

                        @foreach ($record['sections'] as $section)
                            <tr class="kts-record-section-row">
                                <th colspan="2">{{ $section['title'] }}</th>
                            </tr>
                            @foreach ($section['rows'] as $row)
                                <tr>
                                    <th>{{ $row['label'] }}</th>
                                    <td>{{ $row['value'] }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>

                <footer class="kts-record-foot">
                    <span>KtsTechAi | Career Transformation Program</span>
                    <span>Official Student Registration Record</span>
                </footer>
            </article>
        </div>
    </section>
@endsection
