<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $report->report_name }}</title>

    <style>
        @page {
            margin: 38px 42px 45px 42px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #334155;
            line-height: 1.55;
        }

        /* HEADER */
        .header {
            text-align: center;
            padding: 12px 0 20px;
            border-bottom: 3px solid #1e3a8a;
            margin-bottom: 24px;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #1e3a8a;
            margin: 0;
        }

        .subtitle {
            font-size: 9px;
            color: #64748b;
            letter-spacing: 1px;
            margin: 6px 0 14px;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }

        .confidential {
            font-size: 8px;
            color: #64748b;
            margin-top: 7px;
        }

        /* SECTIONS */
        .section {
            margin-bottom: 17px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            padding-bottom: 6px;
            border-bottom: 1px solid #cbd5e1;
            margin-bottom: 9px;
        }

        /* INFORMATION TABLE */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 7px 9px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 29%;
            font-weight: bold;
            color: #475569;
        }

        /* DATA TABLE */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data-table th {
            background: #1e3a8a;
            color: #ffffff;
            padding: 8px 6px;
            text-align: left;
            font-size: 8px;
        }

        .data-table td {
            border: 1px solid #dbe2ea;
            padding: 7px 6px;
            vertical-align: top;
            font-size: 8px;
            word-wrap: break-word;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        /* CONTENT BOX */
        .content-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 11px;
            margin-top: 6px;
            line-height: 1.7;
        }

        /* EVIDENCE CARD */
        .evidence-card {
            border: 1px solid #dbe2ea;
            padding: 11px;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .evidence-name {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        /* HASH DISPLAY */
        .hash-label {
            font-size: 8px;
            font-weight: bold;
            color: #475569;
            margin-top: 9px;
            margin-bottom: 4px;
        }

        .hash-value {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7px;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 8px;
            word-wrap: break-word;
        }

        .verification-result {
            font-weight: bold;
        }

        /* ANALYSIS */
        .analysis-card {
            border: 1px solid #dbe2ea;
            padding: 11px;
            margin-bottom: 12px;
        }

        .analysis-heading {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 9px;
        }

        .analysis-meta {
            margin-bottom: 9px;
            line-height: 1.9;
        }

        /* FINDINGS */
        .finding-card {
            border-left: 3px solid #1e3a8a;
            background: #f8fafc;
            padding: 11px;
            margin-bottom: 11px;
            page-break-inside: avoid;
        }

        /* GENERAL */
        .muted {
            color: #64748b;
        }

        .empty {
            color: #64748b;
            font-style: italic;
            padding: 8px 0;
        }

        .small-text {
            font-size: 8px;
        }

        /* FOOTER */
        .footer {
            border-top: 1px solid #cbd5e1;
            padding-top: 9px;
            margin-top: 25px;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }
    </style>
</head>

<body>

    {{-- REPORT HEADER --}}
    <div class="header">
        <p class="brand">EVISCOPE</p>

        <p class="subtitle">
            DIGITAL FORENSIC INVESTIGATION PLATFORM
        </p>

        <p class="report-title">
            {{ $report->report_name }}
        </p>

        <p class="confidential">
            CONFIDENTIAL INVESTIGATION REPORT
        </p>
    </div>


    {{-- 1. REPORT INFORMATION --}}
    <div class="section">

        <div class="section-title">
            1. Report Information
        </div>

        <table class="info-table">
            <tr>
                <td>Report ID</td>
                <td>RPT-{{ $report->id }}</td>
            </tr>

            <tr>
                <td>Report Title</td>
                <td>{{ $report->report_name }}</td>
            </tr>

            <tr>
                <td>Investigator</td>
                <td>{{ $report->user->name ?? 'Not available' }}</td>
            </tr>

            <tr>
                <td>Generated Date</td>
                <td>
                    {{ $report->generated_at
                        ? $report->generated_at->format('d M Y, h:i A')
                        : now()->format('d M Y, h:i A') }}
                </td>
            </tr>
        </table>

    </div>


    {{-- 2. CASE INFORMATION --}}
    <div class="section">

        <div class="section-title">
            2. Investigation Case Information
        </div>

        <table class="info-table">
            <tr>
                <td>Case ID</td>
                <td>{{ $case->case_code }}</td>
            </tr>

            <tr>
                <td>Case Title</td>
                <td>{{ $case->case_title }}</td>
            </tr>

            <tr>
                <td>Scam Category</td>
                <td>{{ $case->scam_type }}</td>
            </tr>

            <tr>
                <td>Case Status</td>
                <td>{{ $case->case_status }}</td>
            </tr>

            <tr>
                <td>Case Date</td>
                <td>
                    {{ $case->case_date
                        ? $case->case_date->format('d M Y')
                        : 'Not available' }}
                </td>
            </tr>

            <tr>
                <td>Reported By</td>
                <td>{{ $case->reported_by ?? 'Not available' }}</td>
            </tr>

            <tr>
                <td>Description</td>
                <td>{{ $case->description ?? 'Not provided' }}</td>
            </tr>
        </table>

    </div>


    {{-- 3. INVESTIGATION SUMMARY --}}
    <div class="section">

        <div class="section-title">
            3. Investigation Summary
        </div>

        <div class="content-box">
            {!! nl2br(e($report->investigation_summary ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- 4. INVESTIGATION OBJECTIVE --}}
    <div class="section">

        <div class="section-title">
            4. Investigation Objective
        </div>

        <div class="content-box">
            {!! nl2br(e($report->investigation_objective ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- 5. METHODOLOGY --}}
    <div class="section">

        <div class="section-title">
            5. Methodology
        </div>

        <div class="content-box">
            {!! nl2br(e($report->methodology ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- 6. DIGITAL EVIDENCE --}}
    <div class="section">

        <div class="section-title">
            6. Digital Evidence Details
        </div>

        @if ($case->evidence->count() > 0)

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Evidence Name</th>
                    <th style="width: 17%;">Category</th>
                    <th style="width: 13%;">File Type</th>
                    <th style="width: 15%;">File Size</th>
                    <th style="width: 30%;">Uploaded Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($case->evidence as $evidence)
                <tr>
                    <td>{{ $evidence->evidence_name }}</td>
                    <td>{{ $evidence->evidence_category }}</td>
                    <td>{{ $evidence->file_type }}</td>
                    <td>
                        {{ number_format($evidence->file_size / 1024, 2) }}
                        KB
                    </td>
                    <td>
                        {{ $evidence->uploaded_at
                                    ? $evidence->uploaded_at->format('d M Y, h:i A')
                                    : 'Not available' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @else

        <p class="empty">
            No digital evidence has been recorded for this case.
        </p>

        @endif

    </div>


    {{-- 7. EVIDENCE INTEGRITY VERIFICATION --}}
    <div class="section">

        <div class="section-title">
            7. Evidence Integrity Verification
        </div>

        @foreach ($case->evidence as $evidence)

        @php
        $latestVerification = $evidence->verifications
        ->sortByDesc('verified_at')
        ->first();
        @endphp

        <div class="evidence-card">

            <div class="evidence-name">
                {{ $evidence->evidence_name }}
            </div>

            @if ($latestVerification)

            <table class="info-table">
                <tr>
                    <td>Verification Result</td>
                    <td class="verification-result">
                        {{ $latestVerification->verification_result }}
                    </td>
                </tr>

                <tr>
                    <td>Verification Date</td>
                    <td>
                        {{ $latestVerification->verified_at
                                    ? $latestVerification->verified_at->format('d M Y, h:i A')
                                    : 'Not available' }}
                    </td>
                </tr>
            </table>

            <div class="hash-label">
                Original SHA-256 Hash
            </div>

            <div class="hash-value">
                {{ $latestVerification->original_hash }}
            </div>

            <div class="hash-label">
                Current SHA-256 Hash
            </div>

            <div class="hash-value">
                {{ $latestVerification->current_hash }}
            </div>

            @else

            <p class="empty">
                No integrity verification record available.
            </p>

            @endif

        </div>

        @endforeach

    </div>



    {{-- 8. DIGITAL EVIDENCE ANALYSIS --}}
    <div class="section">

        <div class="section-title">
            8. Digital Evidence Analysis Results
        </div>

        @foreach ($case->evidence as $evidence)

        <div class="analysis-card">

            <div class="analysis-heading">
                {{ $evidence->evidence_name }}
            </div>

            @php
            $latestAnalysis = $evidence->analysisResults
            ->sortByDesc('analysis_date')
            ->first();
            @endphp

            @if ($latestAnalysis)

            <div class="analysis-meta">
                <strong>Analysis Type:</strong>
                {{ $latestAnalysis->analysis_type }}
                <br>

                <strong>Analysis Date:</strong>
                {{ $latestAnalysis->analysis_date
                            ? $latestAnalysis->analysis_date->format('d M Y, h:i A')
                            : 'Not available' }}
                <br>

                <strong>Confidence Score:</strong>
                {{ $latestAnalysis->confidence_score !== null
                            ? $latestAnalysis->confidence_score . '%'
                            : 'Not provided' }}
            </div>

            <div class="content-box">
                <strong>Analysis Result</strong>

                <p>
                    {!! nl2br(e($latestAnalysis->result ?: 'No result recorded.')) !!}
                </p>
            </div>

            @if ($latestAnalysis->rules->count() > 0)

            <p>
                <strong>Matched Detection Rules</strong>
            </p>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 24%;">Rule Name</th>
                        <th style="width: 17%;">Type</th>
                        <th style="width: 23%;">Severity</th>
                        <th style="width: 36%;">Matched Indicator</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($latestAnalysis->rules as $rule)
                    <tr>
                        <td>{{ $rule->rule_name }}</td>
                        <td>{{ $rule->indicator_type }}</td>
                        <td>{{ $rule->severity }}</td>
                        <td>
                            {{ $rule->pivot->matched_indicator ?? 'Not available' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @endif

            @else

            <p class="empty">
                Not Analysed — No analysis result is available for this evidence.
            </p>

            @endif

        </div>

        @endforeach

    </div>



    {{-- 9. ANALYSIS AND DISCUSSION --}}
    <div class="section">

        <div class="section-title">
            9. Analysis and Discussion
        </div>

        <div class="content-box">
            {!! nl2br(e($report->analysis_discussion ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- 10. INVESTIGATION FINDINGS --}}
    <div class="section">

        <div class="section-title">
            10. Investigation Findings
        </div>

        @if ($findings->count() > 0)

        @foreach ($findings as $index => $finding)

        <div class="finding-card">
            <strong>
                Finding {{ $index + 1 }}:
                {{ $finding->finding_title }}
            </strong>

            <p>
                {!! nl2br(e($finding->finding_description)) !!}
            </p>

            <p class="small-text muted">
                Recorded Date:
                {{ $finding->recorded_at
                            ? $finding->recorded_at->format('d M Y, h:i A')
                            : 'Not available' }}
            </p>

            @if ($finding->evidence)
            <p class="small-text muted">
                Related Evidence:
                {{ $finding->evidence->evidence_name }}
            </p>
            @endif
        </div>

        @endforeach

        @else

        <p class="empty">
            No investigation findings have been recorded.
        </p>

        @endif

    </div>


    {{-- 11. CONCLUSION --}}
    <div class="section">

        <div class="section-title">
            11. Conclusion
        </div>

        <div class="content-box">
            {!! nl2br(e($report->conclusion ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- 12. RECOMMENDATIONS --}}
    <div class="section">

        <div class="section-title">
            12. Recommendations
        </div>

        <div class="content-box">
            {!! nl2br(e($report->recommendations ?: 'Not provided.')) !!}
        </div>

    </div>


    {{-- REPORT FOOTER --}}
    <div class="footer">
        <strong>EVISCOPE</strong>
        <br>
        Digital Forensic Investigation Platform
        <br>
        Confidential Investigation Report
        <br>
        Report ID: RPT-{{ $report->id }}
    </div>

</body>

</html>