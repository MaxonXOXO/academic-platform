<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>S6 Open Elective — Branch-Wise Unregistered Students List</title>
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
      color: #991b1b;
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
      margin: 8px 0 4px 0;
      padding-left: 5px;
      border-left: 3px solid #dc2626;
    }
    .summary-table,
    .roster-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8.8px;
      table-layout: fixed;
      margin-bottom: 8px;
    }
    .roster-table thead,
    .summary-table thead {
      display: table-header-group;
    }
    .roster-table tr,
    .summary-table tr {
      page-break-inside: avoid;
    }
    .summary-table th,
    .summary-table td,
    .roster-table th,
    .roster-table td {
      border: 1px solid #334155;
      padding: 3.5px 5px;
      text-align: left;
      word-wrap: break-word;
      overflow-wrap: break-word;
      vertical-align: middle;
    }
    .summary-table th {
      background-color: #1e293b;
      color: #ffffff;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 8px;
    }
    .roster-table th {
      background-color: #7f1d1d;
      color: #ffffff;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 8px;
    }
    .roster-table tbody tr:nth-child(even) {
      background-color: #fef2f2;
    }
    .summary-table tfoot td {
      background-color: #f1f5f9;
      font-weight: bold;
    }
    .center { text-align: center !important; }
    .bold { font-weight: bold; }
    .mono {
      font-family: DejaVu Sans Mono, monospace;
      font-size: 8.3px;
    }
    .badge-warn {
      display: inline-block;
      padding: 1px 5px;
      background-color: #fee2e2;
      border: 1px solid #fca5a5;
      color: #991b1b;
      font-weight: bold;
      font-size: 8px;
      border-radius: 2px;
    }
    .badge-ok {
      display: inline-block;
      padding: 1px 5px;
      background-color: #dcfce7;
      border: 1px solid #86efac;
      color: #166534;
      font-weight: bold;
      font-size: 8px;
      border-radius: 2px;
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
  @if($isAllBranches)
    <div class="branch-page {{ count($branchReports) > 0 ? 'page-break' : '' }}">
      <div class="header">
        <div class="college-name">Carmel Polytechnic College, Alappuzha</div>
        <div class="college-sub">SBTE Revision 2021 &bull; Semester 6 Open Elective &bull; Academic Year {{ $settings->academic_year ?? '2026-2027' }}</div>
        <div class="doc-title">Institutional Summary &mdash; Branch-Wise Unregistered Students</div>
      </div>

      <div class="section-heading">Branch-Wise Registration &amp; Pending Count</div>
      <table class="summary-table">
        <thead>
          <tr>
            <th class="center" style="width: 10%;">Branch</th>
            <th style="width: 34%;">Department Name</th>
            <th style="width: 23%;">Class Tutor</th>
            <th class="center" style="width: 11%;">Total S5</th>
            <th class="center" style="width: 11%;">Registered</th>
            <th class="center" style="width: 11%;">Unregistered</th>
          </tr>
        </thead>
        <tbody>
          @foreach($summaryRows as $row)
            <tr>
              <td class="center bold">{{ $row['branch'] }}</td>
              <td class="bold">{{ $row['branch_full'] }}</td>
              <td>{{ $row['tutor_name'] }}</td>
              <td class="center">{{ $row['total_s5'] }}</td>
              <td class="center">{{ $row['registered_count'] }}</td>
              <td class="center">
                @if($row['unregistered_count'] > 0)
                  <span class="badge-warn">{{ $row['unregistered_count'] }}</span>
                @else
                  <span class="badge-ok">0</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" class="center">TOTAL ACROSS ALL BRANCHES</td>
            <td class="center">{{ $grandTotalS5 }}</td>
            <td class="center">{{ $grandTotalRegistered }}</td>
            <td class="center">{{ $grandTotalUnregistered }}</td>
          </tr>
        </tfoot>
      </table>

      <div class="footer-note">
        Generated via Carmel Linx Academic Portal on {{ $generatedAt }}
      </div>
    </div>
  @endif

  @forelse($branchReports as $reportIndex => $report)
    <div class="branch-page {{ ($reportIndex < count($branchReports) - 1) ? 'page-break' : '' }}">
      <div class="header">
        <div class="college-name">Carmel Polytechnic College, Alappuzha</div>
        <div class="college-sub">SBTE Revision 2021 &bull; Semester 6 Open Elective &bull; Academic Year {{ $settings->academic_year ?? '2026-2027' }}</div>
        <div class="doc-title">Unregistered Students List &mdash; {{ $report['branch_full'] }} ({{ $report['branch'] }})</div>
      </div>

      <table class="meta-table">
        <tr>
          <td class="meta-label">Parent Branch</td>
          <td class="meta-val bold">{{ $report['branch_full'] }} ({{ $report['branch'] }})</td>
          <td class="meta-label">Unregistered</td>
          <td class="meta-val bold" style="color: #991b1b;">{{ $report['unregistered_count'] }} of {{ $report['total_s5'] }} Approved S5 Students</td>
        </tr>
        <tr>
          <td class="meta-label">Class Tutor</td>
          <td class="meta-val">{{ $report['tutor_name'] }}</td>
          <td class="meta-label">Registered</td>
          <td class="meta-val">{{ $report['registered_count'] }} Students</td>
        </tr>
      </table>

      <div class="section-heading">Students Who Have Not Submitted Open Elective Preferences ({{ $report['branch'] }})</div>
      <table class="roster-table">
        <thead>
          <tr>
            <th class="center" style="width: 7%;">Sl.</th>
            <th class="center" style="width: 9%;">Roll</th>
            <th style="width: 14%;">Adm No</th>
            <th style="width: 18%;">SBTE / Reg No</th>
            <th style="width: 34%;">Student Name</th>
            <th style="width: 18%;">Phone / Guardian</th>
          </tr>
        </thead>
        <tbody>
          @forelse($report['students'] as $sIdx => $st)
            @php
              $regDisplay = !empty($st->sbte_reg_no) ? $st->sbte_reg_no : ($st->reg_no ?? '-');
              $contact = !empty($st->phone) ? $st->phone : (!empty($st->guardian_mobile) ? $st->guardian_mobile . ' (G)' : '-');
            @endphp
            <tr>
              <td class="center">{{ $sIdx + 1 }}</td>
              <td class="center bold">{{ !empty($st->roll_no) ? $st->roll_no : '-' }}</td>
              <td class="mono">{{ $st->adm_no ?? '-' }}</td>
              <td class="mono">{{ $regDisplay }}</td>
              <td class="bold">{{ strtoupper($st->name) }}</td>
              <td class="mono">{{ $contact }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="center" style="padding: 12px; color: #166534; font-weight: bold;">
                All {{ $report['total_s5'] }} Approved S5 students in {{ $report['branch_full'] }} ({{ $report['branch'] }}) have registered!
              </td>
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
    @if(!$isAllBranches)
      <div style="text-align: center; padding: 30px; font-size: 12px;">
        No unregistered students found.
      </div>
    @endif
  @endforelse
</body>
</html>
