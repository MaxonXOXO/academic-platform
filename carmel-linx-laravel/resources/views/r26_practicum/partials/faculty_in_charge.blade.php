@php
  $staffList = $assignedStaff ?? collect();
  if ($staffList->isEmpty() && isset($batchSubject) && !empty($batchSubject->id)) {
      $staffList = \Illuminate\Support\Facades\DB::table('subject_staff_assignments')
          ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
          ->where('subject_staff_assignments.batch_subject_id', $batchSubject->id)
          ->orderBy('subject_staff_assignments.id', 'asc')
          ->select('staff_profiles.name', 'staff_profiles.designation', 'staff_profiles.branch', 'staff_profiles.mobile_no')
          ->get();
  }

  $labDesignations = ['demonstrator', 'tradesman', 'trade_instructor', 'laboratory_assistant', 'workshop_instructor'];
  $formatPrimary = function ($s) {
      $desg = trim(str_replace('_', ' ', (string)($s->designation ?? '')));
      $branch = trim((string)($s->branch ?? ''));
      $meta = $desg !== '' ? ($branch !== '' ? "{$desg}, {$branch}" : $desg) : $branch;
      return $meta !== '' ? "{$s->name} ({$meta})" : $s->name;
  };
  $formatLab = function ($s) {
      $desg = trim(str_replace('_', ' ', (string)($s->designation ?? '')));
      return $desg !== '' ? "{$s->name} ({$desg})" : $s->name;
  };

  $primaryFormatted = $staffList
      ->filter(fn($s) => !in_array(strtolower(trim($s->designation ?? '')), $labDesignations))
      ->map($formatPrimary)
      ->values()
      ->implode(', ');

  $labList = $staffList
      ->filter(fn($s) => in_array(strtolower(trim($s->designation ?? '')), $labDesignations))
      ->map($formatLab)
      ->values()
      ->all();

  if (count($labList) > 1) {
      $lastLab = array_pop($labList);
      $labFormatted = implode(', ', $labList) . ' & ' . $lastLab;
  } else {
      $labFormatted = $labList[0] ?? '';
  }

  if ($primaryFormatted === '' && $labFormatted === '') {
      $primaryFormatted = $lecturerName ?? 'Faculty Member';
  } elseif ($primaryFormatted === '' && $labFormatted !== '') {
      $primaryFormatted = $labFormatted;
      $labFormatted = '';
  }
@endphp
<span style="font-weight:700;">{{ $primaryFormatted }}</span>@if($labFormatted !== '')<div style="font-size:10.5px; font-weight:400; color:#334155; margin-top:2px;">{{ $labFormatted }}</div>@endif
