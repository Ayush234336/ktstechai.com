@extends('layouts.app')

@section('title', 'Student Registration Record - ' . $record['student_name'] . ' | KtsTechAi')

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
                    </div>
                </header>

                <div class="kts-record-title-block">
                    <h1>STUDENT REGISTRATION RECORD</h1>
                    <p>Student: {{ $record['student_name'] }} | Registration ID: {{ $record['reference_code'] }} | Submission: {{ $record['submission_date'] }}</p>
                </div>

                <!-- Band 1: PROGRAM / COURSE -->
                <div class="kts-rec-sec-bar">PROGRAM / COURSE</div>
                <table class="kts-record-table kts-rec-mb">
                    <tbody>
                        <tr>
                            <th class="kts-rec-th-sm">Selected Program</th>
                            <td>{{ $record['selected_program'] }}</td>
                            <th class="kts-rec-th-sm">Preferred Training Mode</th>
                            <td>{{ $record['preferred_training_mode'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Band 2: 1. PERSONAL + 2. EDUCATIONAL + Blank STUDENT PHOTO Box -->
                <div class="kts-rec-top-split kts-rec-mb">
                    <div>
                        <div class="kts-rec-sec-bar">1. PERSONAL INFORMATION</div>
                        <table class="kts-record-table kts-rec-mb-sm">
                            <tbody>
                                @foreach ($record['personal'] as $row)
                                    <tr>
                                        <th>{{ $row['label'] }}</th>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="kts-rec-sec-bar">2. EDUCATIONAL DETAILS</div>
                        <table class="kts-record-table">
                            <tbody>
                                @foreach ($record['educational'] as $row)
                                    <tr>
                                        <th>{{ $row['label'] }}</th>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="kts-rec-photo-slot" aria-label="Student Photo Space">
                        <strong>STUDENT PHOTO</strong>
                        <span>35 &times; 45 mm</span>
                    </div>
                </div>

                <!-- Band 3: 3. PARENT / GUARDIAN DETAILS -->
                <div class="kts-rec-sec-bar">3. PARENT / GUARDIAN DETAILS</div>
                <table class="kts-record-table kts-rec-mb">
                    <tbody>
                        <tr>
                            <th class="kts-rec-th-sm">Parent / Guardian Name</th>
                            <td>{{ $record['guardian']['name'] }}</td>
                            <th class="kts-rec-th-sm">Relationship</th>
                            <td>{{ $record['guardian']['relationship'] }}</td>
                            <th class="kts-rec-th-sm">Contact Number</th>
                            <td>{{ $record['guardian']['mobile'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Band 4: 4. ADDRESS DETAILS -->
                <div class="kts-rec-sec-bar kts-rec-mb-sm">4. ADDRESS DETAILS</div>
                <div class="kts-rec-addr-grid kts-rec-mb">
                    <div>
                        <div class="kts-rec-sec-bar">CURRENT ADDRESS</div>
                        <table class="kts-record-table">
                            <tbody>
                                @foreach ($record['current_address'] as $row)
                                    <tr>
                                        <th class="kts-rec-th-xs">{{ $row['label'] }}</th>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <div class="kts-rec-sec-bar">PERMANENT ADDRESS</div>
                        <table class="kts-record-table">
                            <tbody>
                                @foreach ($record['permanent_address'] as $row)
                                    <tr>
                                        <th class="kts-rec-th-xs">{{ $row['label'] }}</th>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Band 5: 5. REFERENCE DETAILS -->
                <div class="kts-rec-sec-bar">5. REFERENCE DETAILS</div>
                <div class="kts-rec-ref-grid">
                    <div class="kts-rec-heard-box">
                        <strong>How Did You Hear About Us?</strong>
                        <p>{{ implode(' • ', $record['heard_about_list']) }}</p>
                    </div>
                    <table class="kts-record-table">
                        <tbody>
                            <tr>
                                <th class="kts-rec-th-sm">Reference Name</th>
                                <td>{{ $record['reference_name'] }}</td>
                            </tr>
                            <tr>
                                <th class="kts-rec-th-sm">Reference Mobile</th>
                                <td>{{ $record['reference_mobile'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <footer class="kts-record-foot">
                    <span>KtsTechAi | Career Transformation Program</span>
                    <span>Confidential Student Record &bull; Page 1 of 1</span>
                </footer>
            </article>
        </div>
    </section>
@endsection
