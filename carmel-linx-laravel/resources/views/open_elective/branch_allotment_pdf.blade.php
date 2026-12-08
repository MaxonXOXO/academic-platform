<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>S6 Open Elective — Branch-Wise Allotment List</title>
  <style>
    @page {
      size: A4 portrait;
      margin: 10mm 9mm 12mm 9mm;
    }
    * {
      box-sizing: border-box;
    }
    body {
      font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
      font-size: 9.5px;
      color: #111827;
      margin: 0;
      padding: 0;
      line-height: 1.3;
    }
    .branch-page {
      width: 100%;
    }
    .page-break {
      page-break-after: always;
    }
    .header {
      text-align: center;
      border-bottom: 2px solid #0f172a;
      padding-bottom: 5px;
      margin-bottom: 8px;
    }
    .college-name {
      font-size: 13.5px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      color: #0f172a;
    }
    .college-sub {
      font-size: 8.5px;
      color: #334155;
      margin-top: 2px;
    }
    .doc-title {
      font-size: 11px;
      font-weight: bold;
      margin-top: 4px;
      text-decoration: underline;
      text-transform: uppercase;
      color: #0f172a;
    }
    .meta-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 8px;
      font-size: 9px;
      table-layout: fixed;
    }
    .meta-table td {
      padding: 3px 6px;
      border: 1px solid #cbd5e1;
      word-wrap: break-word;
    }
    .meta-label {
      font-weight: bold;
      background-color: #f1f5f9;
      color: #1e293b;
      width: 18%;
    }
    .meta-val {
      width: 32%;
      color: #0f172a;
    }
    .section-heading {
      font-size: 9.5px;
      font-weight: bold;
      text-transform: uppercase;
      color: #0f172a;
      margin: 6px 0 4px 0;
      padding-left: 5px;
      border-left: 3px solid #0284c7;
    }
    .summary-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 9px;
      font-size: 8.5px;
      table-layout: fixed;
    }
    .summary-table th,
    .summary-table td {
      border: 1px solid #475569;
      padding: 3px 5px;
      text-align: left;
      word-wrap: break-word;
    }
    .summary-table th {
      background-color: #e2e8f0;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 8px;
      color: #0f172a;
    }
    .roster-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8.8px;
      table-layout: fixed;
    }
    .roster-table thead {
      display: table-header-group;
    }
    .roster-table tr {
      page-break-inside: avoid;
    }
    .roster-table th,
    .roster-table td {
      border: 1px solid #334155;
      padding: 3px 4px;
      text-align: left;
      word-wrap: break-word;
      overflow-wrap: break-word;
      vertical-align: middle;
    }
    .roster-table th {
      background-color: #0f172a;
      color: #ffffff;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 8px;
    }
    .roster-table tbody tr:nth-child(even) {
      background-color: #f8fafc;
    }
    .center {
      text-align: center !important;
    }
    .right {
      text-align: right !important;
    }
    .bold {
      font-weight: bold;
    }
    .mono {
      font-family: DejaVu Sans Mono, monospace;
      font-size: 8.3px;
    }
    .badge-dept {
      display: inline-block;
      padding: 1px 4px;
      background-color: #e0f2fe;
      border: 1px solid #7dd3fc;
      color: #0369a1;
      font-weight: bold;
      font-size: 8px;
      border-radius: 2px;
    }
    .badge-unallotted {
      display: inline-block;
      padding: 1px 4px;
      background-color: #fef2f2;
      border: 1px solid #fca5a5;
      color: #b91c1c;
      font-weight: bold;
      font-size: 8px;
    }
    .signatures-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 26px;
      page-break-inside: avoid;
    }
    .signatures-table td {
      width: 33.33%;
      text-align: center;
      vertical-align: bottom;
      padding: 0 12px;
    }
    .sig-line {
      border-top: 1px solid #1e293b;
      padding-top: 4px;
      font-size: 8.8px;
      font-weight: bold;
      color: #1e293b;
    }
    .footer-note {
      margin-top: 8px;
      font-size: 7.5px;
      color: #64748b;
      text-align: right;
    }
  </style>
</head>
<body>
  @forelse($branchReports as $reportIndex => $report)
    <div class="branch-page {{ ($reportIndex < count($branchReports) - 1) ? 'page-break' : '' }}">
      <div class="header">
        <div class="college-name">Carmel Polytechnic College, Alappuzha</div>
        <div class="college-sub">SBTE Revision 2021 &bull; Semester 6 Open Elective &bull; Academic Year {{ $settings->academic_year ?? '2026-2027' }}</div>
        <div class="doc-title">Branch-Wise Open Elective Allotment List &mdash; {{ $report['branch_full'] }} ({{ $report['branch'] }})</div>
      </div>

      <table class="meta-table">
        <tr>
          <td class="meta-label">Parent Branch</td>
          <td class="meta-val bold">{{ $report['branch_full'] }} ({{ $report['branch'] }})</td>
          <td class="meta-label">Total Students</td>
          <td class="meta-val bold">{{ $report['total_students'] }} (Allotted: {{ $report['allotted_count'] }}@if(($report['exempt_count'] ?? 0) > 0), Internship: {{ $report['exempt_count'] }}@endif @if($report['unallotted_count'] > 0), Pending: {{ $report['unallotted_count'] }}@endif)</td>
        </tr>
        <tr>
          <td class="meta-label">Class Tutor</td>
          <td class="meta-val">{{ $report['tutor_name'] }}</td>
          <td class="meta-label">Allotment Status</td>
          <td class="meta-val">
            @if($settings->is_released_to_hods)
              Finalized &amp; Released
            @else
              Provisional / Trial Allotment
            @endif
          </td>
        </tr>
      </table>

      <div class="section-heading">Course-Wise Distribution Summary ({{ $report['branch'] }} Students)</div>
      <table class="summary-table">
        <thead>
          <tr>
            <th class="center" style="width: 6%;">#</th>
            <th class="center" style="width: 12%;">Code</th>
            <th style="width: 38%;">Allotted Open Elective Course</th>
            <th class="center" style="width: 12%;">Offering Dept</th>
            <th style="width: 22%;">Course Faculty</th>
            <th class="center" style="width: 10%;">Students</th>
          </tr>
        </thead>
        <tbody>
          @forelse($report['course_summary'] as $cIdx => $cs)
            <tr>
              <td class="center">{{ $cIdx + 1 }}</td>
              <td class="center mono bold">{{ $cs['course_code'] }}</td>
              <td class="bold">{{ $cs['course_title'] }}</td>
              <td class="center"><span class="badge-dept">{{ $cs['offering_branch'] }}</span></td>
              <td>{{ $cs['faculty_name'] }}</td>
              <td class="center bold">{{ $cs['count'] }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="center">No courses allotted yet for {{ $report['branch'] }}.</td>
            </tr>
          @endforelse
          @if(($report['exempt_count'] ?? 0) > 0)
            <tr style="background:#fffbeb;">
              <td class="center">{{ count($report['course_summary']) + 1 }}</td>
              <td class="center mono bold">INTERN</td>
              <td class="bold" style="color:#b45309;">Industrial Internship (Exempted from Open Elective)</td>
              <td class="center"><span class="badge-dept" style="background:#fef3c7;color:#92400e;">{{ $report['branch'] }}</span></td>
              <td>Removed from OE Allotment</td>
              <td class="center bold" style="color:#b45309;">{{ $report['exempt_count'] }}</td>
            </tr>
          @endif
        </tbody>
      </table>

      <div class="section-heading">Student-Wise Open Elective Allocation Register ({{ $report['branch'] }})</div>
      <table class="roster-table">
        <thead>
          <tr>
            <th class="center" style="width: 6%;">Sl.</th>
            <th class="center" style="width: 7%;">Roll</th>
            <th style="width: 15%;">SBTE Reg No</th>
            <th style="width: 26%;">Student Name</th>
            <th style="width: 34%;">Allotted Open Elective Course</th>
            <th class="center" style="width: 12%;">Course Dept</th>
          </tr>
        </thead>
        <tbody>
          @forelse($report['students'] as $sIdx => $reg)
            @php
              $rollNo = $reg->student && !empty($reg->student->roll_no) ? $reg->student->roll_no : '-';
              $course = $reg->allottedCourse;
            @endphp
            <tr>
              <td class="center">{{ $sIdx + 1 }}</td>
              <td class="center bold">{{ $rollNo }}</td>
              <td class="mono">{{ $reg->sbte_reg_no }}</td>
              <td class="bold">{{ strtoupper($reg->student_name) }}</td>
              <td>
                @if($reg->is_internship_exempt)
                  <span style="display:inline-block;padding:2px 6px;border-radius:3px;font-size:8px;font-weight:bold;background:#fef3c7;color:#92400e;border:1px solid #f59e0b;">INTERNSHIP (Removed from OE)</span>
                @elseif($course)
                  <span class="mono bold">{{ $course->course_code }}</span> &ndash; {{ $course->course_title }}
                @else
                  <span class="badge-unallotted">NOT ALLOTTED</span>
                @endif
              </td>
              <td class="center">
                @if($reg->is_internship_exempt)
                  <span class="badge-dept" style="background:#fef3c7;color:#92400e;">INTERN</span>
                @elseif($course)
                  <span class="badge-dept">{{ $course->offering_branch }}</span>
                @else
                  -
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="center">No student registration records found for {{ $report['branch'] }}.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <table class="signatures-table">
        <tr>
          <td><div class="sig-line">Class Tutor ({{ $report['branch'] }})</div></td>
          <td><div class="sig-line">Head of Department ({{ $report['branch'] }})</div></td>
          <td><div class="sig-line">Principal</div></td>
        </tr>
      </table>

      <div class="footer-note">
        Generated via Carmel Linx Academic Portal on {{ $generatedAt }}
      </div>
    </div>
  @empty
    <div style="text-align: center; padding: 30px; font-size: 12px;">
      No Open Elective allotment records found for the selected branch.
    </div>
  @endforelse
</body>
</html>
