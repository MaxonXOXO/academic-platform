<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BatchSubject;
use App\Models\Student;
use App\Models\PracticalExperiment;
use App\Models\PracticalExperimentMark;
use App\Models\PracticalEvaluation;
use App\Models\PracticalTest;
use App\Models\PracticalTestMark;
use App\Models\R26StudentLabBatch;
use Illuminate\Support\Facades\Session;
use DB;

/**
 * VirtualClassroomPracticalController
 *
 * Desktop Virtual Lab for R2021 Practical/Lab subjects.
 * Uses the canonical R2021 model set (PracticalExperiment, PracticalExperimentMark,
 * PracticalEvaluation, PracticalTest, PracticalTestMark) — same tables as the mobile
 * controller — ensuring both faculty (on any device) see the same data for the same class.
 *
 * NOTE: Previously this controller used R26 models (r26_practical_experiment_evaluations, etc.)
 * which caused data isolation between desktop and mobile. This has been corrected.
 */
class VirtualClassroomPracticalController extends Controller
{
    private function getStaff()
    {
        $userId = session('userId') ?? Session::get('userId');
        if (!$userId) return null;
        return \App\Models\StaffProfile::where('mobile_no', $userId)->first();
    }

    /**
     * Display the R2021 Practical Virtual Classroom (desktop).
     */
    public function show($batchSubjectId)
    {
        $staff = $this->getStaff();
        if (!$staff) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::with(['classroom', 'courseFile'])->findOrFail($batchSubjectId);

        // Safeguard: If subject is Theory, redirect to the Theory classroom
        if (strtolower($batchSubject->subject_type ?? '') === 'theory') {
            return redirect("/classroom/theory/{$batchSubjectId}");
        }

        // Fetch students enrolled in this classroom
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get();

        // Fetch lab batch designations (R26StudentLabBatch is shared across R2021 too — batch_subject_id keyed)
        $labBatches = R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)
            ->get()
            ->keyBy('reg_no');

        // ── Auto-sync Experiments With Class Logs & Marks ───────────────────
        \App\Http\Controllers\AttendanceController::syncPracticalExperimentsWithLogs($batchSubjectId);

        // ── R2021 Experiment Setup ──────────────────────────────────────────────
        // Experiments are configured per batch_subject in practical_experiments table.
        $experiments = PracticalExperiment::where('batch_subject_id', $batchSubjectId)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED) ASC, experiment_no ASC')
            ->get();

        $totalExperiments = $experiments->count();
        $expIds = $experiments->pluck('id')->toArray();

        // All experiment marks for this subject (all students, all experiments)
        $allExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $expIds)->get();

        // Build groupBy: experiment_no => collection (for backward-compat with blade template slots)
        $experimentLogs = collect();
        foreach ($experiments as $exp) {
            $marksForExp = $allExpMarks->where('practical_experiment_id', $exp->id);
            // Store under experiment_no key, each item carries reg_no, rubric fields, total_mark
            $experimentLogs[$exp->experiment_no] = $marksForExp->map(function($m) use ($exp) {
                return (object)[
                    'reg_no'           => $m->reg_no,
                    'experiment_no'    => $exp->experiment_no,
                    'date'             => $m->evaluation_date ?: ($exp->conducted_date ?? null),
                    'evaluation_date'  => $m->evaluation_date ?: ($exp->conducted_date ?? null),
                    'rough_record'     => $m->rough_record,
                    'fair_record'      => $m->fair_record,
                    'prerequisites'    => $m->prerequisites,
                    'work_done'        => $m->work_done,
                    'result'           => $m->result,
                    'total_mark'       => $m->total_mark,
                ];
            });
        }

        // Open-ended marks from practical_evaluations table
        $openEndedLogs = collect();
        $evalRecords = PracticalEvaluation::where('batch_subject_id', $batchSubjectId)->get();
        foreach ($evalRecords as $ev) {
            if ($ev->micro_project > 0 || $ev->open_ended_topic) {
                $openEndedLogs[$ev->reg_no] = (object)[
                    'reg_no'        => $ev->reg_no,
                    'micro_project' => $ev->micro_project,
                    'topic'         => $ev->open_ended_topic,
                ];
            }
        }

        // Series exam marks from practical_tests & practical_test_marks
        $seriesExamLogs = collect();
        $testRecords = PracticalTest::where('batch_subject_id', $batchSubjectId)->get();
        $testIds = $testRecords->pluck('id')->toArray();
        $allTestMarks = PracticalTestMark::whereIn('practical_test_id', $testIds)->get();
        $t1 = $testRecords->where('test_name', 'Test 1')->first();
        $t2 = $testRecords->where('test_name', 'Test 2')->first();
        foreach ($testRecords as $t) {
            $marksForTest = $allTestMarks->where('practical_test_id', $t->id);
            $seriesExamLogs[$t->test_name] = $marksForTest->map(function($tm) use ($t) {
                return (object)[
                    'reg_no'         => $tm->reg_no,
                    'test_name'      => $t->test_name,
                    'max_marks'      => $t->max_marks,
                    'marks_obtained' => $tm->marks_obtained,
                ];
            });
        }

        // Attendance from class_logs_attendance
        $classLogs = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubject->id)
            ->orderBy('date', 'asc')
            ->orderBy('period', 'asc')
            ->get(['id', 'date', 'period', 'topics_covered', 'lesson_plan_id', 'present_students', 'absent_students', 'sub_batch']);

        // Normalize student attendance slots and actual engaged hours
        $batchUniqueSlots = ['1' => [], '2' => [], 'Whole' => []];
        $allUniqueSlots = [];
        $studentPresentSlots = [];

        foreach ($classLogs as $log) {
            $slotKey = $log->date . '_P' . $log->period;
            $allUniqueSlots[$slotKey] = true;
            $sb = (string)($log->sub_batch ?? 'Whole');
            if ($sb === '1' || $sb === 1) {
                $batchUniqueSlots['1'][$slotKey] = true;
            } elseif ($sb === '2' || $sb === 2) {
                $batchUniqueSlots['2'][$slotKey] = true;
            } else {
                $batchUniqueSlots['Whole'][$slotKey] = true;
            }

            $pList = json_decode($log->present_students ?? '[]', true) ?: [];
            if (is_array($pList)) {
                foreach ($pList as $rNo) {
                    $studentPresentSlots[$rNo][$slotKey] = true;
                }
            }
        }

        $b1Scheduled = count($batchUniqueSlots['1']) + count($batchUniqueSlots['Whole']);
        $b2Scheduled = count($batchUniqueSlots['2']) + count($batchUniqueSlots['Whole']);
        $wholeScheduled = count($allUniqueSlots);
        $totalAttClasses = $wholeScheduled ?: $classLogs->count();

        $assignedBatches = \App\Models\R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)
            ->whereIn('reg_no', $students->pluck('reg_no'))
            ->pluck('lab_batch', 'reg_no');

        // Authoritative official attendance from TEAMS upload in student_attendance
        $officialAttendance = DB::table('student_attendance')
            ->whereIn('reg_no', $students->pluck('reg_no'))
            ->where('subject_code', $batchSubject->subject_code)
            ->get()
            ->groupBy('reg_no');

        // Check official TEAMS attendance record or manual override from subject_official_attendances
        $subjectOfficialAttendance = \App\Models\SubjectOfficialAttendance::where('batch_subject_id', $batchSubjectId)
            ->get()
            ->keyBy('reg_no');

        // Pre-compute attendance mark per student
        $attendanceMarks = [];
        $evalMap = $evalRecords->keyBy('reg_no');
        foreach ($students as $sIdx => $st) {
            $rNo = $st->reg_no;

            $labBatch = null;
            if (isset($assignedBatches[$rNo])) {
                $labBatch = (string)$assignedBatches[$rNo];
            } elseif ($batchSubject->lab_batch_cutoff && $st->roll_no !== null) {
                $labBatch = ((int)$st->roll_no <= (int)$batchSubject->lab_batch_cutoff) ? '1' : '2';
            } elseif ($batchSubject->lab_batch_mode === 'full') {
                $labBatch = '1';
            } else {
                $mid = (int)ceil($students->count() / 2);
                $labBatch = ($sIdx < $mid) ? '1' : '2';
            }

            if ($batchSubject->subject_type === 'Theory') {
                $totalForStudent = $wholeScheduled ?: $totalAttClasses;
            } elseif ($labBatch === '1') {
                $totalForStudent = $b1Scheduled > 0 ? $b1Scheduled : ($wholeScheduled ?: $totalAttClasses);
            } elseif ($labBatch === '2') {
                $totalForStudent = $b2Scheduled > 0 ? $b2Scheduled : ($wholeScheduled ?: $totalAttClasses);
            } else {
                $totalForStudent = $wholeScheduled ?: $totalAttClasses;
            }

            $rawPresent = isset($studentPresentSlots[$rNo]) ? count($studentPresentSlots[$rNo]) : 0;
            $present = min($totalForStudent, $rawPresent);
            $logAttPct = $totalForStudent > 0 ? round(($present / $totalForStudent) * 100, 2) : 0.0;

            // Prioritize authoritative TEAMS upload or manual override from subject_official_attendances
            $offRec = $subjectOfficialAttendance->get($rNo)
                ?: (!empty($st->sbte_reg_no) ? $subjectOfficialAttendance->get($st->sbte_reg_no) : null);
            if ($offRec && ($offRec->override_percentage !== null || $offRec->teams_percentage !== null || $offRec->final_percentage !== null)) {
                $pct = (float)$offRec->final_percentage;
                $attMark = (float)$offRec->final_mark;
            } else {
                $stOfficial = $officialAttendance->get($rNo, collect());
                if ($stOfficial->isNotEmpty()) {
                    if ($batchSubject->subject_type !== 'Theory' && ($batchSubject->lab_batch_mode === 'split' || !empty($labBatch))) {
                        $stFiltered = $stOfficial->filter(function($att) use ($labBatch) {
                            $sb = (string)($att->sub_batch ?? 'Whole');
                            if ($sb === $labBatch || $sb === 'Whole') return true;
                            return in_array($att->status, ['Present', 'Late']);
                        });
                        if ($stFiltered->isNotEmpty()) {
                            $stOfficial = $stFiltered;
                        }
                    }
                    $offTot = $stOfficial->count();
                    $offPres = $stOfficial->whereIn('status', ['Present', 'Late'])->count();
                    $pct = ($offTot > 0) ? round(($offPres / $offTot) * 100, 2) : 0.0;
                } else {
                    $pct = $logAttPct;
                }
                $attMark = \App\Services\AttainmentService::calculateR21AttendanceMark($pct, 15.0);
            }

            $attendanceMarks[$rNo] = [
                'percentage' => $pct,
                'mark' => $attMark,
                'total_classes' => $totalForStudent,
                'present_classes' => $present,
            ];
        }

        // ── Conducted Experiments / Class Logs ─────────────────────────────────
        // ── Conducted Experiments / Class Logs ─────────────────────────────────
        // Build conducted session details list for the Completed Experiments table.
        // Group raw period logs into consolidated practical session entries (by date, sub_batch).
        $studentRollMap = $students->pluck('roll_no', 'reg_no');

        // Group continuous per-period logs into consolidated sessions by (date, sub_batch)
        $groupedLogs = $classLogs->groupBy(function($l) {
            return $l->date . '###' . ($l->sub_batch ?? 'Whole');
        });

        $logSessions = [];
        foreach ($groupedLogs as $groupKey => $logs) {
            $first = $logs->first();
            $topics = $logs->pluck('topics_covered')->filter()->map(fn($t) => trim($t))->unique()->values();
            $topic = $topics->isNotEmpty() ? $topics->implode(' / ') : trim($first->topics_covered ?? '');
            if (!$topic && !$first->lesson_plan_id) continue;

            $date = $first->date;
            $subBatchVal = $first->sub_batch ?? 'Whole';
            $batchLabel = ($subBatchVal === '1' || $subBatchVal === 1) ? 'Batch 1' : (($subBatchVal === '2' || $subBatchVal === 2) ? 'Batch 2' : 'Whole Class');
            $periods = $logs->pluck('period')->unique()->sort()->values()->all();
            $hoursCount = count($periods);
            $periodStr = $hoursCount > 0 ? implode(', ', array_map(fn($p) => 'P' . $p, $periods)) : 'Session';
            $hoursText = "{$hoursCount} " . ($hoursCount === 1 ? 'hr' : 'hrs') . " ({$periodStr})";

            $pList = [];
            $aList = [];
            foreach ($logs as $l) {
                $pl = json_decode($l->present_students ?? '[]', true) ?: [];
                $al = json_decode($l->absent_students ?? '[]', true) ?: [];
                if (!empty($pl) || !empty($al)) {
                    $pList = $pl;
                    $aList = $al;
                    break;
                }
            }
            $totalInLog = count($pList) + count($aList);
            $presentCount = count($pList);
            $absentCount = count($aList);

            $absentRolls = collect($aList)->map(fn($r) => $studentRollMap->get($r))->filter(fn($r) => $r !== null)->sort()->values()->all();
            $absentRollsStr = !empty($absentRolls) ? implode(', ', $absentRolls) : ($presentCount > 0 ? 'None' : '-');

            $logSessions[] = [
                'date' => $date,
                'sub_batch' => $subBatchVal,
                'batch_label' => $batchLabel,
                'periods' => $periods,
                'hours_count' => $hoursCount,
                'hours_text' => $hoursText,
                'topic' => $topic,
                'lesson_plan_id' => $first->lesson_plan_id,
                'present_count' => $presentCount,
                'absent_count'  => $absentCount,
                'absent_roll_nos' => $absentRollsStr,
                'total_count' => $totalInLog > 0 ? $totalInLog : $students->count(),
                'attendance_pct'=> $totalInLog > 0 ? round(($presentCount / $totalInLog) * 100, 1) : 0.0,
            ];
        }

        $conductedDetails = [];

        // Map every conducted logSession into conductedDetails
        foreach ($logSessions as $idx => $s) {
            $matchedExps = [];
            $topic = $s['topic'];

            foreach ($experiments as $exp) {
                $expNo = trim((string)$exp->experiment_no);
                $expTitle = strtolower(trim((string)($exp->title ?? '')));

                $matches = false;
                if (preg_match('/\b(?:exp|experiment|ex|expt)\.?\s*#?\s*0*' . preg_quote($expNo, '/') . '\b/i', $topic)) {
                    $matches = true;
                } elseif (preg_match('/\b(?:exp|experiment|ex|expt|experiments|expts)s?\.?\s*#?([0-9\s,&-]+)/i', $topic, $mList)) {
                    $nums = preg_split('/[\s,&-]+/', $mList[1]);
                    if (in_array($expNo, array_map('trim', $nums))) {
                        $matches = true;
                    }
                } elseif (!empty($expTitle) && strlen($expTitle) >= 6) {
                    $tLower = strtolower($topic);
                    if (str_contains($tLower, $expTitle) || (strlen($tLower) >= 6 && str_contains($expTitle, $tLower))) {
                        $matches = true;
                    }
                }

                if ($matches) {
                    $matchedExps[] = $exp;
                }
            }

            if (!empty($matchedExps)) {
                $expId = $matchedExps[0]->id;
                $coTag = $matchedExps[0]->co_tag ?? 'CO1';
                $expNoLabel = count($matchedExps) === 1
                    ? ('Exp ' . $matchedExps[0]->experiment_no)
                    : ('Exp ' . collect($matchedExps)->pluck('experiment_no')->implode(', '));
            } else {
                $expId = null;
                $coTag = 'CO1';
                $tLower = strtolower($topic);
                if (str_contains($tLower, 'repeat')) {
                    $expNoLabel = 'Repeat Lab';
                } elseif (str_contains($tLower, 'series exam 1') || str_contains($tLower, 'series 1')) {
                    $expNoLabel = 'Series Exam 1';
                } elseif (str_contains($tLower, 'series exam 2') || str_contains($tLower, 'series 2')) {
                    $expNoLabel = 'Series Exam 2';
                } elseif (str_contains($tLower, 'open ended')) {
                    $expNoLabel = 'Open Ended Project';
                } elseif (str_contains($tLower, 'revision')) {
                    $expNoLabel = 'Practical Revision';
                } else {
                    $expNoLabel = 'Lab Session ' . ($idx + 1);
                }
            }

            $conductedDetails[] = [
                'experiment_id'   => $expId,
                'experiment_ids'  => collect($matchedExps)->pluck('id')->all(),
                'experiment_no'   => $expNoLabel,
                'title'           => $topic,
                'co_tag'          => $coTag,
                'date'            => $s['date'],
                'periods'         => $s['periods'],
                'hours_count'     => $s['hours_count'],
                'hours_text'      => $s['hours_text'],
                'batch'           => $s['batch_label'],
                'sub_batch'       => $s['sub_batch'],
                'present_count'   => $s['present_count'],
                'absent_count'    => $s['absent_count'],
                'absent_roll_nos' => $s['absent_roll_nos'],
                'total_count'     => $s['total_count'],
                'attendance_pct'  => $s['attendance_pct'],
            ];
        }

        // If any syllabus experiment with marks or conducted_date has no matching session entry, append as fallback
        $allCoveredExpIds = collect($conductedDetails)->pluck('experiment_ids')->flatten()->filter()->unique()->all();
        foreach ($experiments as $exp) {
            $alreadyCovered = in_array($exp->id, $allCoveredExpIds) || collect($conductedDetails)->contains(fn($c) => $c['experiment_id'] === $exp->id);
            $hasMarks = $allExpMarks->where('practical_experiment_id', $exp->id)->where('total_mark', '>', 0)->count() > 0;
            if (!$alreadyCovered && ($hasMarks || !empty($exp->conducted_date))) {
                $gradedCount = $allExpMarks->where('practical_experiment_id', $exp->id)->where('total_mark', '>', 0)->count();
                $conductedDetails[] = [
                    'experiment_id'   => $exp->id,
                    'experiment_no'   => 'Exp ' . $exp->experiment_no,
                    'title'           => $exp->title,
                    'co_tag'          => $exp->co_tag ?? 'CO1',
                    'date'            => $exp->conducted_date ?: now()->toDateString(),
                    'periods'         => [1, 2, 3],
                    'hours_count'     => 3,
                    'hours_text'      => '3 hrs (Lab)',
                    'batch'           => 'Whole Class',
                    'sub_batch'       => 'Whole',
                    'present_count'   => $gradedCount,
                    'absent_count'    => 0,
                    'absent_roll_nos' => 'None',
                    'total_count'     => $students->count(),
                    'attendance_pct'  => $students->count() > 0 ? round(($gradedCount / $students->count()) * 100, 1) : 0.0,
                ];
            }
        }

        // Order completed experiments: Batch 1 in initial rows, then Batch 2, then Whole Class / others
        usort($conductedDetails, function($a, $b) {
            $batchRank = function($item) {
                $sb = (string)($item['sub_batch'] ?? '');
                $b = strtolower((string)($item['batch'] ?? ''));
                if ($sb === '1' || str_contains($b, 'batch 1') || $b === 'b1') return 1;
                if ($sb === '2' || str_contains($b, 'batch 2') || $b === 'b2') return 2;
                return 3;
            };
            $rA = $batchRank($a);
            $rB = $batchRank($b);
            if ($rA !== $rB) return $rA <=> $rB;

            return strcmp((string)($a['date'] ?? ''), (string)($b['date'] ?? ''));
        });

        // Determine syllabus experiments completed and total conducted sessions count
        $syllabusCompletedCount = $experiments->isEmpty()
            ? count($conductedDetails)
            : $experiments->filter(function($exp) use ($conductedDetails, $allExpMarks) {
                $hasMark = $allExpMarks->where('practical_experiment_id', $exp->id)->where('total_mark', '>', 0)->isNotEmpty();
                $hasSession = collect($conductedDetails)->contains(fn($c) => $c['experiment_id'] == $exp->id);
                return $hasMark || $hasSession || !empty($exp->conducted_date);
            })->count();

        $conductedSessionsCount = count($conductedDetails);
        $conductedCount = $syllabusCompletedCount;

        $actualLabHours = $classLogs->map(function($l) {
            return $l->date . '_P' . $l->period;
        })->unique()->count();
        if ($actualLabHours === 0 && $conductedSessionsCount > 0) {
            $actualLabHours = $conductedSessionsCount * 3;
        }

        // ── Per-Student Experiment Detail Map ─────────────────────────────────
        // Used by the student detail popup: shows each experiment's rubric marks + graded status
        $studentExpDetail = [];
        $gradedCount      = [];

        foreach ($students as $student) {
            $regNo = $student->reg_no;
            $studentExpDetail[$regNo] = [];
            $graded = 0;

            foreach ($experiments as $exp) {
                $mark = $allExpMarks
                    ->where('practical_experiment_id', $exp->id)
                    ->where('reg_no', $regNo)
                    ->first();

                $isGraded = $mark !== null && (
                    (float)$mark->total_mark > 0 ||
                    (float)$mark->rough_record > 0 ||
                    (float)$mark->fair_record > 0 ||
                    (float)$mark->prerequisites > 0 ||
                    (float)$mark->work_done > 0 ||
                    (float)$mark->result > 0
                );
                if ($isGraded) $graded++;

                $studentExpDetail[$regNo][$exp->id] = [
                    'exp_id'    => $exp->id,
                    'exp_no'    => $exp->experiment_no,
                    'title'     => $exp->title,
                    'co_tag'    => $exp->co_tag ?? '',
                    'rough'     => $isGraded ? (float)$mark->rough_record   : null,
                    'fair'      => $isGraded ? (float)$mark->fair_record    : null,
                    'obs'       => $isGraded ? (float)$mark->prerequisites  : null,
                    'proc'      => $isGraded ? (float)$mark->work_done      : null,
                    'viva'      => $isGraded ? (float)$mark->result         : null,
                    'total'     => $isGraded ? (float)$mark->total_mark     : null,
                    'graded'    => $isGraded,
                ];
            }

            $gradedCount[$regNo] = $graded;
        }

        // ── Pre-calculate consolidated scores for all students (Table 4.1 CIA Breakdown / 75) ──
        $consolidatedScores = [];
        foreach ($students as $student) {
            $regNo = $student->reg_no;

            // 1. Lab Work — average across actually graded experiments
            $studentExpScores = [];
            foreach ($experiments as $exp) {
                $mark = $allExpMarks
                    ->where('practical_experiment_id', $exp->id)
                    ->where('reg_no', $regNo)
                    ->first();
                if ($mark && (float)$mark->total_mark > 0) {
                    $studentExpScores[] = floatval($mark->total_mark);
                }
            }
            $totalCompletedExps = ($conductedCount > 0) ? $conductedCount : ($experiments->count() > 0 ? $experiments->count() : 1);
            $totalDivisor = max($totalCompletedExps, count($studentExpScores), 1);
            $calculatedSplit375 = round(array_sum($studentExpScores) / $totalDivisor, 2);
            $avgLabWork375 = $calculatedSplit375;

            // 2. Open-Ended (max 7.5 direct — stored as micro_project in PracticalEvaluation)
            $eval = $evalMap->get($regNo);
            if ($eval && $eval->lab_work_marks !== null && $eval->lab_work_marks !== '') {
                $avgLabWork375 = round((float)$eval->lab_work_marks, 2);
            }
            $openEndedMark = $eval ? round((float)$eval->micro_project, 2) : 0.0;

            // 3. Tests — avg of Test 1 + Test 2 total scores (each max 15)
            $t1Score = 0; $t2Score = 0;
            if ($t1) {
                $t1Score = $allTestMarks->where('practical_test_id', $t1->id)->where('reg_no', $regNo)->sum('marks_obtained');
            }
            if ($t2) {
                $t2Score = $allTestMarks->where('practical_test_id', $t2->id)->where('reg_no', $regNo)->sum('marks_obtained');
            }
            $scaledTests15 = round(($t1Score + $t2Score) / 2, 2);
            $avgTest40 = $scaledTests15;

            // 4. Attendance mark (slab, out of 15)
            $attMark = $attendanceMarks[$regNo]['mark'] ?? 0;

            // CIA Total out of 75 - Whole Number
            $totalCIA = (int)round($avgLabWork375 + $openEndedMark + $scaledTests15 + $attMark);

            $hasDirectOverride = ($eval && $eval->lab_work_marks !== null && $eval->lab_work_marks !== '');

            $consolidatedScores[$regNo] = [
                'avg_lab_work_375'     => $avgLabWork375,
                'scaled_lab_work_30'   => $avgLabWork375,   // alias for template
                'calculated_split_375' => $calculatedSplit375,
                'open_ended_mark'      => $openEndedMark,
                'scaled_open_ended_10' => $openEndedMark,  // alias for template
                'test1_score'          => $t1Score,
                'test2_score'          => $t2Score,
                'avg_test_40'          => round($avgTest40, 2),
                'scaled_series_15'     => $scaledTests15,
                'att_mark_15'          => $attMark,
                'total_cia_60'         => $totalCIA,        // alias (actually /75)
                'total_cia_75'         => $totalCIA,
                'has_direct_override'  => $hasDirectOverride,
                'direct_lab_work'      => $hasDirectOverride ? (float)$eval->lab_work_marks : null,
            ];
        }

        $labBatchConfig = [
            'mode' => $batchSubject->lab_batch_mode ?: 'split',
            'cutoff' => $batchSubject->lab_batch_cutoff,
            'is_configured' => $labBatches->isNotEmpty() || $batchSubject->lab_batch_cutoff !== null,
            'b1_count' => $students->filter(fn($s) => in_array($labBatches->get($s->reg_no)->lab_batch ?? '', ['1', 'Batch 1', 'Batch A']))->count(),
            'b2_count' => $students->filter(fn($s) => in_array($labBatches->get($s->reg_no)->lab_batch ?? '', ['2', 'Batch 2', 'Batch B']))->count(),
        ];

        return view('virtual_classroom_practical', compact(
            'batchSubject',
            'students',
            'labBatches',
            'experiments',
            'totalExperiments',
            'conductedCount',
            'syllabusCompletedCount',
            'conductedSessionsCount',
            'experimentLogs',
            'openEndedLogs',
            'seriesExamLogs',
            'attendanceMarks',
            'consolidatedScores',
            'studentExpDetail',
            'gradedCount',
            'conductedDetails',
            'actualLabHours',
            'labBatchConfig'
        ));
    }

    /**
     * Save experiment marks for a single experiment (desktop grading modal).
     * Writes to practical_experiment_marks via PracticalExperimentMark (R2021 model).
     */
    public function saveExperimentMarks(Request $request, $batchSubjectId)
    {
        if (\App\Models\ConsolidatedCiaApproval::isLockedForSubject($batchSubjectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Consolidated CIA marks for this semester have been approved and locked by the Head of Department. Edits are disabled.'
            ], 403);
        }

        $staff  = $this->getStaff();
        $expNo  = $request->input('experiment_no', 'Exp 1');
        $title  = $request->input('title', '');
        $marksData = $request->input('marks', []);

        // Resolve experiment record (create if not exists)
        $exp = PracticalExperiment::firstOrCreate(
            ['batch_subject_id' => $batchSubjectId, 'experiment_no' => $expNo],
            ['title' => $title, 'co_tag' => 'CO1']
        );
        if ($title && $exp->title !== $title) {
            $exp->title = $title;
            $exp->save();
        }

        $expDate = $request->input('date', $request->input('exp_date', $request->input('evaluation_date')));

        $hasAnyGenuineMarks = false;
        foreach ($marksData as $regNo => $criteria) {
            $rough = min(5.0,  (float)($criteria['c1'] ?? 0));   // Rough Record max 5
            $fair  = min(7.5,  (float)($criteria['c2'] ?? 0));   // Fair Record max 7.5
            $obs   = min(7.5,  (float)($criteria['c3'] ?? 0));   // Observation & Prep max 7.5
            $proc  = min(7.5,  (float)($criteria['c4'] ?? 0));   // Procedure & Punctuality max 7.5
            $viva  = min(10.0, (float)($criteria['c5'] ?? 0));   // Viva max 10
            $total = $rough + $fair + $obs + $proc + $viva;      // max 37.5

            if ($total > 0) {
                $hasAnyGenuineMarks = true;
            }

            $markData = [
                'assessor_mobile_no' => $staff->mobile_no ?? null,
                'rough_record'       => $rough,
                'fair_record'        => $fair,
                'prerequisites'      => $obs,    // Observation & Prep
                'work_done'          => $proc,   // Procedure & Punctuality
                'result'             => $viva,   // Viva / Output
                'total_mark'         => $total,
            ];
            if ($expDate) {
                $markData['evaluation_date'] = $expDate;
            }

            PracticalExperimentMark::updateOrCreate(
                [
                    'practical_experiment_id' => $exp->id,
                    'reg_no'                  => $regNo,
                ],
                $markData
            );
        }

        // Only stamp conducted_date if at least one student has genuine marks (> 0)
        if ($expDate && empty($exp->conducted_date) && $hasAnyGenuineMarks) {
            $exp->conducted_date = $expDate;
            $exp->save();
        }

        // Reconcile experiments with class logs & marks
        \App\Http\Controllers\AttendanceController::syncPracticalExperimentsWithLogs($batchSubjectId);

        return response()->json(['success' => true, 'message' => 'Experiment marks saved successfully!']);
    }

    /**
     * Save open-ended / micro-project marks (desktop).
     * Writes to practical_evaluations.micro_project (R2021 model).
     */
    public function saveOpenEndedMarks(Request $request, $batchSubjectId)
    {
        if (\App\Models\ConsolidatedCiaApproval::isLockedForSubject($batchSubjectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Consolidated CIA marks for this semester have been approved and locked by the Head of Department. Edits are disabled.'
            ], 403);
        }

        $staff = $this->getStaff();
        $marksData = $request->input('marks', []);

        foreach ($marksData as $regNo => $criteria) {
            // c1 is the single open-ended score slider (max 7.5)
            $openMark = min(7.5, (float)($criteria['c1'] ?? 0));
            $topic    = $criteria['title'] ?? '';

            PracticalEvaluation::updateOrCreate(
                ['batch_subject_id' => $batchSubjectId, 'reg_no' => $regNo],
                [
                    'assessor_mobile_no' => $staff->mobile_no ?? null,
                    'micro_project'      => $openMark,
                    'open_ended_topic'   => $topic,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Open-ended experiment evaluation saved!']);
    }

    /**
     * Save series/test exam marks (desktop).
     * "Series 1" → Test 1, "Series 2" → Test 2.
     * Writes to practical_test_marks (R2021 model).
     */
    public function saveSeriesExamMarks(Request $request, $batchSubjectId)
    {
        if (\App\Models\ConsolidatedCiaApproval::isLockedForSubject($batchSubjectId)) {
            return response()->json([
                'success' => false,
                'message' => 'Consolidated CIA marks for this semester have been approved and locked by the Head of Department. Edits are disabled.'
            ], 403);
        }

        $staff    = $this->getStaff();
        $seriesNo = $request->input('series_no', 'Series 1');
        $testName = $seriesNo === 'Series 2' ? 'Test 2' : 'Test 1';
        $marksData = $request->input('marks', []);

        $test = PracticalTest::firstOrCreate(
            ['batch_subject_id' => $batchSubjectId, 'test_name' => $testName],
            ['questions' => []]
        );

        foreach ($marksData as $regNo => $criteria) {
            // c1+c2+c3 from the slider UI (3-criteria format, max 5+5+5 = 15 internal, stored on /40 scale)
            $c1 = (float)($criteria['c1'] ?? 0);
            $c2 = (float)($criteria['c2'] ?? 0);
            $c3 = (float)($criteria['c3'] ?? 0);
            $total = $c1 + $c2 + $c3; // total out of 15 max from UI (scaled to display as /40)

            // Store combined as CO1 (for Test 1) or CO3 (for Test 2)
            $co = $testName === 'Test 1' ? 'CO1' : 'CO3';
            PracticalTestMark::updateOrCreate(
                ['practical_test_id' => $test->id, 'reg_no' => $regNo, 'co_tag' => $co],
                ['marks_obtained' => $total, 'assessor_mobile_no' => $staff->mobile_no ?? null]
            );
        }

        return response()->json(['success' => true, 'message' => 'Practical Series Exam marks saved!']);
    }

    /**
     * Assign student to a lab batch (Batch A / Batch B).
     */
    public function assignLabBatch(Request $request, $batchSubjectId)
    {
        $regNo    = $request->input('reg_no');
        $labBatch = $request->input('lab_batch');

        if (empty($labBatch)) {
            R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)
                ->where('reg_no', $regNo)
                ->delete();
        } else {
            R26StudentLabBatch::updateOrCreate(
                ['batch_subject_id' => $batchSubjectId, 'reg_no' => $regNo],
                ['lab_batch' => $labBatch]
            );
        }

        return response()->json(['success' => true, 'message' => 'Lab batch assigned successfully!']);
    }

    /**
     * Attendance log API — returns per-session (date+period+topic) attendance
     * for the given batch_subject_id. Client-side filters by student reg_no.
     */
    public function getAttendanceLog(Request $request, $subjectId)
    {
        $rawLogs = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $subjectId)
            ->orderBy('date', 'asc')
            ->orderBy('period', 'asc')
            ->get(['id', 'date', 'period', 'topics_covered', 'sub_batch', 'present_students', 'absent_students']);

        // Group continuous per-period logs into consolidated sessions by (date, sub_batch)
        $grouped = $rawLogs->groupBy(function($log) {
            return $log->date . '###' . ($log->sub_batch ?? 'Whole');
        });

        $result = [];
        foreach ($grouped as $groupKey => $logs) {
            $first = $logs->first();
            $periods = $logs->pluck('period')->unique()->sort()->values()->all();
            $periodStr = count($periods) > 1 ? implode(', ', $periods) : (string)($periods[0] ?? $first->period);

            $topics = $logs->pluck('topics_covered')->filter()->map(fn($t) => trim($t))->unique()->values();
            $topicStr = $topics->isNotEmpty() ? $topics->implode(' / ') : ($first->topics_covered ?? '—');

            $pList = [];
            $aList = [];
            foreach ($logs as $l) {
                $pl = json_decode($l->present_students ?? '[]', true) ?: [];
                $al = json_decode($l->absent_students ?? '[]', true) ?: [];
                if (!empty($pl) || !empty($al)) {
                    $pList = $pl;
                    $aList = $al;
                    break;
                }
            }

            $sbVal = $first->sub_batch ?? 'Whole';
            $sbLabel = ($sbVal === '1' || $sbVal === 1) ? 'Batch 1' : (($sbVal === '2' || $sbVal === 2) ? 'Batch 2' : ($sbVal ?: 'Whole'));

            $result[] = [
                'date'      => $first->date,
                'period'    => $periodStr,
                'periods'   => $periods,
                'topic'     => $topicStr,
                'sub_batch' => $sbLabel,
                'present'   => $pList,
                'absent'    => $aList,
            ];
        }

        return response()->json([
            'status'         => 'SUCCESS',
            'total_sessions' => count($result),
            'logs'           => $result,
        ]);
    }

    /**
     * Save/update CIA summary (open-ended, series tests, attendance marks) for a single student.
     * Can be invoked from both Desktop and Mobile student detail modals.
     */
    public function saveStudentCiaSummary(Request $request, $batchSubjectId)
    {
        $staff = $this->getStaff();
        $assessorMobile = $staff->mobile_no ?? Session::get('userId');

        $regNo          = $request->input('reg_no');
        $labWorkMark    = $request->has('lab_work_mark') && $request->input('lab_work_mark') !== '' && $request->input('lab_work_mark') !== null ? (float)$request->input('lab_work_mark') : ($request->has('lab_work_marks') && $request->input('lab_work_marks') !== '' && $request->input('lab_work_marks') !== null ? (float)$request->input('lab_work_marks') : null);
        $openEndedMark  = $request->has('open_ended_mark') && $request->input('open_ended_mark') !== '' && $request->input('open_ended_mark') !== null ? (float)$request->input('open_ended_mark') : null;
        $openEndedTopic = $request->input('open_ended_topic');
        $test1          = $request->has('test1') && $request->input('test1') !== '' && $request->input('test1') !== null ? (float)$request->input('test1') : null;
        $test2          = $request->has('test2') && $request->input('test2') !== '' && $request->input('test2') !== null ? (float)$request->input('test2') : null;
        $attendanceMark = $request->has('attendance_mark') && $request->input('attendance_mark') !== '' && $request->input('attendance_mark') !== null ? (float)$request->input('attendance_mark') : null;

        if (!$regNo) {
            return response()->json(['success' => false, 'message' => 'Student registration number is required.'], 400);
        }

        // 1. Update PracticalEvaluation (open-ended & attendance marks)
        $eval = PracticalEvaluation::firstOrNew([
            'batch_subject_id' => $batchSubjectId,
            'reg_no'           => $regNo
        ]);
        $eval->assessor_mobile_no = $assessorMobile;
        if ($request->has('lab_work_mark') || $request->has('lab_work_marks')) {
            $eval->lab_work_marks = $labWorkMark !== null ? min(37.5, max(0, $labWorkMark)) : null;
        }
        if ($openEndedMark !== null) {
            $eval->micro_project = min(7.5, max(0, $openEndedMark));
        }
        if ($openEndedTopic !== null) {
            $eval->open_ended_topic = $openEndedTopic;
        }
        if ($attendanceMark !== null) {
            $eval->attendance_marks = min(15, max(0, $attendanceMark));
        } elseif ($eval->attendance_marks === null) {
            $batchSubj = BatchSubject::find($batchSubjectId);
            if ($batchSubj) {
                $stOfficial = DB::table('student_attendance')
                    ->where('reg_no', $regNo)
                    ->where('subject_code', $batchSubj->subject_code)
                    ->get();
                if ($stOfficial->isNotEmpty()) {
                    $labBatch = \App\Models\R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)->where('reg_no', $regNo)->value('lab_batch');
                    if (!$labBatch && $batchSubj->lab_batch_cutoff) {
                        $stObj = \App\Models\Student::where('reg_no', $regNo)->first();
                        if ($stObj && $stObj->roll_no !== null) {
                            $labBatch = ((int)$stObj->roll_no <= (int)$batchSubj->lab_batch_cutoff) ? '1' : '2';
                        }
                    }
                    if ($batchSubj->subject_type !== 'Theory' && ($batchSubj->lab_batch_mode === 'split' || !empty($labBatch))) {
                        $stFiltered = $stOfficial->filter(function($att) use ($labBatch) {
                            $sb = (string)($att->sub_batch ?? 'Whole');
                            if ($sb === $labBatch || $sb === 'Whole') return true;
                            return in_array($att->status, ['Present', 'Late']);
                        });
                        if ($stFiltered->isNotEmpty()) {
                            $stOfficial = $stFiltered;
                        }
                    }
                    $offTot = $stOfficial->count();
                    $offPres = $stOfficial->whereIn('status', ['Present', 'Late'])->count();
                    $pct = ($offTot > 0) ? round(($offPres / $offTot) * 100, 2) : 0.0;
                    $eval->attendance_marks = \App\Services\AttainmentService::calculateR21AttendanceMark($pct, 15.0);
                }
            }
        }
        $eval->save();

        // 2. Update Practical Tests
        if ($test1 !== null) {
            $t1 = PracticalTest::firstOrCreate(
                ['batch_subject_id' => $batchSubjectId, 'test_name' => 'Test 1'],
                ['questions' => []]
            );
            PracticalTestMark::updateOrCreate(
                ['practical_test_id' => $t1->id, 'reg_no' => $regNo, 'co_tag' => 'CO1'],
                ['marks_obtained' => min(40, max(0, $test1)), 'assessor_mobile_no' => $assessorMobile]
            );
        }

        if ($test2 !== null) {
            $t2 = PracticalTest::firstOrCreate(
                ['batch_subject_id' => $batchSubjectId, 'test_name' => 'Test 2'],
                ['questions' => []]
            );
            PracticalTestMark::updateOrCreate(
                ['practical_test_id' => $t2->id, 'reg_no' => $regNo, 'co_tag' => 'CO3'],
                ['marks_obtained' => min(40, max(0, $test2)), 'assessor_mobile_no' => $assessorMobile]
            );
        }

        // 3. Compute updated consolidated CIA
        $experiments = PracticalExperiment::where('batch_subject_id', $batchSubjectId)->get();
        $expIds = $experiments->pluck('id')->toArray();
        $allExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $expIds)
            ->where('reg_no', $regNo)
            ->get();

        $sumExp = $allExpMarks->sum('total_mark');
        $cntExp = $allExpMarks->count();
        $avgLabWork = $cntExp > 0 ? round($sumExp / $cntExp, 2) : 0.0;
        if ($eval->lab_work_marks !== null && $eval->lab_work_marks !== '') {
            $avgLabWork = (float)$eval->lab_work_marks;
        }

        $t1Score = $test1;
        $t2Score = $test2;
        if ($t1Score === null) {
            $t1Obj = PracticalTest::where('batch_subject_id', $batchSubjectId)->where('test_name', 'Test 1')->first();
            if ($t1Obj) {
                $m = PracticalTestMark::where('practical_test_id', $t1Obj->id)->where('reg_no', $regNo)->first();
                $t1Score = $m ? (float)$m->marks_obtained : 0.0;
            } else {
                $t1Score = 0.0;
            }
        }
        if ($t2Score === null) {
            $t2Obj = PracticalTest::where('batch_subject_id', $batchSubjectId)->where('test_name', 'Test 2')->first();
            if ($t2Obj) {
                $m = PracticalTestMark::where('practical_test_id', $t2Obj->id)->where('reg_no', $regNo)->first();
                $t2Score = $m ? (float)$m->marks_obtained : 0.0;
            } else {
                $t2Score = 0.0;
            }
        }

        $avgTest = ($t1Score + $t2Score) / 2;
        if ($t1Score > 15.0 || $t2Score > 15.0) {
            $scaledTests15 = round(($avgTest / 40) * 15, 2);
        } else {
            $scaledTests15 = round($avgTest, 2);
        }
        $avgTest40 = ($t1Score > 15.0 || $t2Score > 15.0) ? $avgTest : round(($scaledTests15 / 15) * 40, 2);

        $attVal = $attendanceMark ?? (float)($eval->attendance_marks ?? 0);
        $oeVal  = $openEndedMark ?? (float)($eval->micro_project ?? 0);
        $totalCIA = (int)round($avgLabWork + $oeVal + $scaledTests15 + $attVal);

        // Sync StudentSemesterMarks
        try {
            $batchSubj = BatchSubject::find($batchSubjectId);
            if ($batchSubj) {
                \App\Models\StudentSemesterMarks::updateOrCreate(
                    [
                        'reg_no'       => $regNo,
                        'subject_code' => $batchSubj->subject_code,
                        'semester'     => $batchSubj->semester
                    ],
                    [
                        'subject_name'   => $batchSubj->subject_name,
                        'internal_marks' => $totalCIA,
                    ]
                );
            }
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'CIA Summary updated successfully!',
            'data'    => [
                'reg_no'               => $regNo,
                'open_ended_mark'      => $oeVal,
                'open_ended_topic'     => $eval->open_ended_topic ?? '',
                'test1_score'          => $t1Score,
                'test2_score'          => $t2Score,
                'avg_test_40'          => round($avgTest40, 2),
                'scaled_series_15'     => $scaledTests15,
                'att_mark_15'          => $attVal,
                'avg_lab_work_375'     => $avgLabWork,
                'has_override'         => ($eval->lab_work_marks !== null && $eval->lab_work_marks !== ''),
                'total_cia'            => $totalCIA,
                'total_cia_75'         => $totalCIA,
            ]
        ]);
    }

    /**
     * Helper to prepare R2021 practical report dataset for printable marksheet views.
     */
    public function getPracticalReportData($batchSubjectId)
    {
        $batchSubject = BatchSubject::with(['classroom', 'courseFile'])->findOrFail($batchSubjectId);

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get();

        $experiments = PracticalExperiment::where('batch_subject_id', $batchSubjectId)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED) ASC, experiment_no ASC')
            ->get();
        $expIds = $experiments->pluck('id')->toArray();
        $allExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $expIds)->get();

        $evaluations = PracticalEvaluation::where('batch_subject_id', $batchSubjectId)->get()->keyBy('reg_no');
        $tests       = PracticalTest::where('batch_subject_id', $batchSubjectId)->get();
        $testIds     = $tests->pluck('id')->toArray();
        $allTestMarks = PracticalTestMark::whereIn('practical_test_id', $testIds)->get();

        // Attendance from class_logs_attendance using fixed batch scheduled hours
        $classLogs = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubjectId)
            ->orderBy('date', 'asc')
            ->orderBy('period', 'asc')
            ->get(['date', 'period', 'sub_batch', 'present_students']);

        $batchUniqueSlots = ['1' => [], '2' => [], 'Whole' => []];
        $allUniqueSlots = [];
        $studentPresentSlots = [];

        foreach ($classLogs as $log) {
            $slotKey = $log->date . '_P' . $log->period;
            $allUniqueSlots[$slotKey] = true;
            $sb = (string)($log->sub_batch ?? 'Whole');
            if ($sb === '1' || $sb === 1) {
                $batchUniqueSlots['1'][$slotKey] = true;
            } elseif ($sb === '2' || $sb === 2) {
                $batchUniqueSlots['2'][$slotKey] = true;
            } else {
                $batchUniqueSlots['Whole'][$slotKey] = true;
            }

            $pList = json_decode($log->present_students ?? '[]', true) ?: [];
            if (is_array($pList)) {
                foreach ($pList as $rNo) {
                    $studentPresentSlots[$rNo][$slotKey] = true;
                }
            }
        }

        $b1Scheduled = count($batchUniqueSlots['1']) + count($batchUniqueSlots['Whole']);
        $b2Scheduled = count($batchUniqueSlots['2']) + count($batchUniqueSlots['Whole']);
        $wholeScheduled = count($allUniqueSlots);
        $totalClasses = $wholeScheduled ?: $classLogs->count();

        $assignedBatches = \App\Models\R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)
            ->whereIn('reg_no', $students->pluck('reg_no'))
            ->pluck('lab_batch', 'reg_no');

        // Authoritative official attendance from TEAMS upload in student_attendance
        $officialAttendance = DB::table('student_attendance')
            ->whereIn('reg_no', $students->pluck('reg_no'))
            ->where('subject_code', $batchSubject->subject_code)
            ->get()
            ->groupBy('reg_no');

        // Check official TEAMS attendance record or manual override from subject_official_attendances
        $subjectOfficialAttendance = \App\Models\SubjectOfficialAttendance::where('batch_subject_id', $batchSubjectId)
            ->get()
            ->keyBy('reg_no');

        $t1 = $tests->where('test_name', 'Test 1')->first();
        $t2 = $tests->where('test_name', 'Test 2')->first();

        $conductedExpIds = $experiments->filter(function($e) use ($allExpMarks) {
            return !empty($e->conducted_date) || $allExpMarks->where('practical_experiment_id', $e->id)->where('total_mark', '>', 0)->count() > 0;
        })->pluck('id')->unique();
        $conductedCount = $conductedExpIds->count();
        $totalCompletedExps = ($conductedCount > 0) ? $conductedCount : ($experiments->count() > 0 ? $experiments->count() : 1);

        $mid = (int)ceil($students->count() / 2);

        $mappedStudents = $students->map(function ($student, $sIdx) use ($batchSubject, $experiments, $allExpMarks, $evaluations, $tests, $allTestMarks, $t1, $t2, $totalClasses, $b1Scheduled, $b2Scheduled, $wholeScheduled, $studentPresentSlots, $totalCompletedExps, $assignedBatches, $officialAttendance, $subjectOfficialAttendance, $mid) {
            $regNo = $student->reg_no;

            $labBatch = null;
            if (isset($assignedBatches[$regNo])) {
                $labBatch = (string)$assignedBatches[$regNo];
            } elseif ($batchSubject->lab_batch_cutoff && $student->roll_no !== null) {
                $labBatch = ((int)$student->roll_no <= (int)$batchSubject->lab_batch_cutoff) ? '1' : '2';
            } elseif ($batchSubject->lab_batch_mode === 'full') {
                $labBatch = '1';
            } else {
                $labBatch = ($sIdx < $mid) ? '1' : '2';
            }

            // Fixed batch-based conducted hours
            if ($batchSubject->subject_type === 'Theory') {
                $totalForStudent = $wholeScheduled ?: $totalClasses;
            } elseif ($labBatch === '1') {
                $totalForStudent = $b1Scheduled > 0 ? $b1Scheduled : ($wholeScheduled ?: $totalClasses);
            } elseif ($labBatch === '2') {
                $totalForStudent = $b2Scheduled > 0 ? $b2Scheduled : ($wholeScheduled ?: $totalClasses);
            } else {
                $totalForStudent = $wholeScheduled ?: $totalClasses;
            }

            // Student attended hours capped at batch conducted hours (for log display)
            $rawPresent = isset($studentPresentSlots[$regNo]) ? count($studentPresentSlots[$regNo]) : 0;
            $presentClasses = min($totalForStudent, $rawPresent);
            $logAttPct = $totalForStudent > 0 ? round(($presentClasses / $totalForStudent) * 100, 2) : 0.0;

            // Prioritize authoritative TEAMS upload or manual override from subject_official_attendances
            $offRec = $subjectOfficialAttendance->get($regNo)
                ?: (!empty($student->sbte_reg_no) ? $subjectOfficialAttendance->get($student->sbte_reg_no) : null);
            if ($offRec && ($offRec->override_percentage !== null || $offRec->teams_percentage !== null || $offRec->final_percentage !== null)) {
                $pct = (float)$offRec->final_percentage;
                $suggestedAttendance = (float)$offRec->final_mark;
            } else {
                $stOfficial = $officialAttendance->get($regNo, collect());
                if ($stOfficial->isNotEmpty()) {
                    if ($batchSubject->subject_type !== 'Theory' && ($batchSubject->lab_batch_mode === 'split' || !empty($labBatch))) {
                        $stFiltered = $stOfficial->filter(function($att) use ($labBatch) {
                            $sb = (string)($att->sub_batch ?? 'Whole');
                            if ($sb === $labBatch || $sb === 'Whole') return true;
                            return in_array($att->status, ['Present', 'Late']);
                        });
                        if ($stFiltered->isNotEmpty()) {
                            $stOfficial = $stFiltered;
                        }
                    }
                    $offTot = $stOfficial->count();
                    $offPres = $stOfficial->whereIn('status', ['Present', 'Late'])->count();
                    $pct = ($offTot > 0) ? round(($offPres / $offTot) * 100, 2) : 0.0;
                } else {
                    $pct = $logAttPct;
                }
                $suggestedAttendance = \App\Services\AttainmentService::calculateR21AttendanceMark($pct, 15.0);
            }

            $eval = $evaluations->get($regNo);
            $microProject = $eval ? (float)$eval->micro_project : 0.00;
            $hasAttOverride = ($offRec && $offRec->override_percentage !== null);
            $attendanceMarks = $hasAttOverride
                ? $suggestedAttendance
                : (($eval && $eval->attendance_marks !== null && $eval->attendance_marks !== '') ? (float)$eval->attendance_marks : $suggestedAttendance);
            
            // ESE Board Marks or Grade
            $boardExam = $eval ? ($eval->board_exam_marks !== null ? $eval->board_exam_marks : null) : null;
            if ($boardExam === null) {
                $bGrade = DB::table('student_board_grades')
                    ->where('reg_no', $regNo)
                    ->where('subject_code', $batchSubject->subject_code)
                    ->value('grade');
                if ($bGrade) {
                    $boardExam = $bGrade;
                }
            }

            // 5 Rubrics Continuous Lab Work (Max 37.5)
            $sumRough = 0; $sumFair = 0; $sumObs = 0; $sumProc = 0; $sumViva = 0;
            $gradedExpCount = 0;
            foreach ($experiments as $exp) {
                $mark = $allExpMarks->where('practical_experiment_id', $exp->id)->where('reg_no', $regNo)->first();
                if ($mark && ($mark->total_mark > 0 || $mark->rough_record > 0 || $mark->fair_record > 0 || $mark->prerequisites > 0 || $mark->work_done > 0 || $mark->result > 0)) {
                    $sumRough += (float)$mark->rough_record;
                    $sumFair  += (float)$mark->fair_record;
                    $sumObs   += (float)$mark->prerequisites;
                    $sumProc  += (float)$mark->work_done;
                    $sumViva  += (float)$mark->result;
                    $gradedExpCount++;
                }
            }

            $totalDivisor = max($totalCompletedExps, $gradedExpCount, 1);
            $avgRough = round($sumRough / $totalDivisor, 2);
            $avgFair  = round($sumFair / $totalDivisor, 2);
            $avgObs   = round($sumObs / $totalDivisor, 2);
            $avgProc  = round($sumProc / $totalDivisor, 2);
            $avgViva  = round($sumViva / $totalDivisor, 2);
            $avgLabWork = round($avgRough + $avgFair + $avgObs + $avgProc + $avgViva, 2);

            // Direct 37.5 manual override check (Revision 2021 Virtual Lab)
            $hasDirectLabWork = ($eval && $eval->lab_work_marks !== null && $eval->lab_work_marks !== '');
            if ($hasDirectLabWork) {
                $avgLabWork = (float)$eval->lab_work_marks;
                // Discard splitup and derive standard SBTE R2021 rubrics proportionally from consolidated 37.5 mark:
                // Weights: Rough (5), Fair (7.5), Obs (7.5), Proc (7.5), Viva (10) = Total 37.5
                if ($avgLabWork > 0) {
                    $avgRough = round($avgLabWork * (5.0 / 37.5), 2);
                    $avgFair  = round($avgLabWork * (7.5 / 37.5), 2);
                    $avgObs   = round($avgLabWork * (7.5 / 37.5), 2);
                    $avgProc  = round($avgLabWork * (7.5 / 37.5), 2);
                    $avgViva  = round($avgLabWork - ($avgRough + $avgFair + $avgObs + $avgProc), 2);
                } else {
                    $avgRough = 0.0; $avgFair = 0.0; $avgObs = 0.0; $avgProc = 0.0; $avgViva = 0.0;
                }
            }

            // Practical Series Tests (Max 15)
            $scoreT1 = $t1 ? (float)$allTestMarks->where('practical_test_id', $t1->id)->where('reg_no', $regNo)->sum('marks_obtained') : 0.0;
            $scoreT2 = $t2 ? (float)$allTestMarks->where('practical_test_id', $t2->id)->where('reg_no', $regNo)->sum('marks_obtained') : 0.0;
            if ($scoreT1 > 15.0) $scoreT1 = round($scoreT1 / 2, 2);
            if ($scoreT2 > 15.0) $scoreT2 = round($scoreT2 / 2, 2);
            $avgTests = round(($scoreT1 + $scoreT2) / 2, 2);

            // Total Internal Assessment (Max 75 - Whole Number)
            $totalInternal = (int)round($avgLabWork + $microProject + $avgTests + $attendanceMarks);

            $student->avg_rough_record = $avgRough;
            $student->avg_fair_record  = $avgFair;
            $student->avg_obs_prep     = $avgObs;
            $student->avg_proc_punct   = $avgProc;
            $student->avg_viva_voce    = $avgViva;
            $student->avg_lab_work     = $avgLabWork;
            $student->tests = [
                'Test 1' => ['total' => $scoreT1],
                'Test 2' => ['total' => $scoreT2],
                'average' => $avgTests
            ];
            $student->micro_project = $microProject;
            $student->attendance_marks = $attendanceMarks;
            $student->attendance_percentage = $pct;
            $student->total_classes = $totalForStudent;
            $student->present_classes = $presentClasses;
            $student->total_internal = $totalInternal;
            $student->board_exam_marks = $boardExam;

            return $student;
        });

        $branchMap = [
            'EL' => 'Electronics Engineering',
            'CE' => 'Civil Engineering',
            'ME' => 'Mechanical Engineering',
            'EE' => 'Electrical & Electronics Engineering',
            'EEE' => 'Electrical & Electronics Engineering',
            'CH' => 'Chemical Engineering',
            'CS' => 'Computer Engineering',
            'CT' => 'Computer Engineering',
            'AU' => 'Automobile Engineering',
        ];
        $branchKey = strtoupper(explode('_', $batchSubject->classroom_id)[0] ?? '');
        $fullDepartment = $branchMap[$branchKey] ?? $branchKey;
        $cleanedBatch = preg_replace('/^[A-Z]+_/', '', $batchSubject->classroom_id);
        $cleanedBatch = str_replace('_', ' - ', $cleanedBatch);

        $assignedStaffList = $batchSubject->getAssignedFacultyList();
        $facultyNames = $batchSubject->getAssignedFacultyNames();

        return [
            'subject' => $batchSubject,
            'fullDepartment' => $fullDepartment,
            'cleanedBatch' => $cleanedBatch,
            'students' => $mappedStudents,
            'totalStudents' => $mappedStudents->count(),
            'currentYear' => date('Y'),
            'assignedStaffList' => $assignedStaffList,
            'facultyNames' => $facultyNames,
        ];
    }

    /**
     * Print Consolidated R2021 Practical Continuous Internal Assessment (CIA 75M) Evaluation Register.
     */
    public function printReport($batchSubjectId)
    {
        return view('classroom_practical_report_print', $this->getPracticalReportData($batchSubjectId));
    }

    /**
     * Print Practical Series Examination Marksheet (15M).
     */
    public function printSeriesReport($batchSubjectId)
    {
        return view('classroom_practical_series_print', $this->getPracticalReportData($batchSubjectId));
    }

    /**
     * Print End-Semester Examination & Consolidated Final Results Marksheet (125M).
     */
    public function printFinalResults($batchSubjectId)
    {
        return view('classroom_practical_final_results_print', $this->getPracticalReportData($batchSubjectId));
    }

    /**
     * Print Completed Practical Experiments & Sessions Log Report.
     */
    public function printExperimentsLog($batchSubjectId)
    {
        $batchSubject = BatchSubject::with('classroom')->findOrFail($batchSubjectId);

        // Reconcile and sync practical experiment conducted dates against class logs and graded marks
        AttendanceController::syncPracticalExperimentsWithLogs($batchSubjectId);

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get();

        $experiments = PracticalExperiment::where('batch_subject_id', $batchSubjectId)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED) ASC, experiment_no ASC')
            ->get();
        $allExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $experiments->pluck('id'))->where('total_mark', '>', 0)->get();

        $classLogs = DB::table('class_logs_attendance')->where('batch_subject_id', $batchSubjectId)->get();

        // Group class logs into consolidated practical sessions by (date, sub_batch)
        $groupedLogs = $classLogs->groupBy(function($l) {
            return $l->date . '###' . ($l->sub_batch ?? 'Whole');
        });

        $studentRollMap = $students->pluck('roll_no', 'reg_no');

        $assignedBatches = DB::table('r26_student_lab_batches')
            ->where('batch_subject_id', $batchSubjectId)
            ->pluck('lab_batch', 'reg_no');

        $b1Students = $students->filter(function($s) use ($assignedBatches, $batchSubject) {
            $b = $assignedBatches->get($s->reg_no) ?: (((int)($s->roll_no ?? 999) <= (int)($batchSubject->lab_batch_cutoff ?: 25)) ? '1' : '2');
            return (string)$b === '1';
        });
        $b2Students = $students->filter(function($s) use ($assignedBatches, $batchSubject) {
            $b = $assignedBatches->get($s->reg_no) ?: (((int)($s->roll_no ?? 999) <= (int)($batchSubject->lab_batch_cutoff ?: 25)) ? '1' : '2');
            return (string)$b === '2';
        });

        $batch1StudentCount = $b1Students->count();
        $batch2StudentCount = $b2Students->count();

        $logSessions = [];
        foreach ($groupedLogs as $groupKey => $logs) {
            $first = $logs->first();
            $topics = $logs->pluck('topics_covered')->filter()->map(fn($t) => trim($t))->unique()->values();
            $topic = $topics->isNotEmpty() ? $topics->implode(' / ') : trim($first->topics_covered ?? '');
            if (!$topic && !$first->lesson_plan_id) continue;

            $date = $first->date;
            $subBatchVal = (string)($first->sub_batch ?? 'Whole');
            $batchLabel = ($subBatchVal === '1') ? 'Batch 1' : (($subBatchVal === '2') ? 'Batch 2' : 'Whole Class');
            $batchStudents = ($subBatchVal === '1') ? $b1Students : (($subBatchVal === '2') ? $b2Students : $students);
            $expectedTotal = $batchStudents->count();

            $periods = $logs->pluck('period')->unique()->sort()->values()->all();
            $hoursCount = count($periods);
            $periodStr = $hoursCount > 0 ? implode(', ', array_map(fn($p) => 'P' . $p, $periods)) : 'Session';
            $hoursText = "{$hoursCount} " . ($hoursCount === 1 ? 'hr' : 'hrs') . " ({$periodStr})";

            $pList = [];
            foreach ($logs as $l) {
                $pl = json_decode($l->present_students ?? '[]', true) ?: [];
                if (!empty($pl)) {
                    $pList = array_unique($pl);
                    break;
                }
            }
            
            // Present students strictly from this batch (handles any duplicates or cross-batch registrations)
            $presStudents = $batchStudents->whereIn('reg_no', $pList);
            $presentCount = $presStudents->count();
            
            // Absent students strictly from this batch (all batch students not present)
            $presRegNos = $presStudents->pluck('reg_no')->all();
            $absStudents = $batchStudents->filter(fn($s) => !in_array($s->reg_no, $presRegNos));
            $absentCount = $absStudents->count();

            $absRolls = $absStudents->pluck('roll_no')
                ->filter(fn($r) => !is_null($r) && $r !== '')
                ->map(fn($r) => (int)$r)
                ->sort()
                ->values()
                ->all();
            $absentRollsStr = count($absRolls) > 0 ? implode(', ', $absRolls) : 'None';

            $logSessions[] = [
                'date' => $date,
                'sub_batch' => $subBatchVal,
                'batch_label' => $batchLabel,
                'periods' => $periods,
                'hours_count' => $hoursCount,
                'hours_text' => $hoursText,
                'topic' => $topic,
                'lesson_plan_id' => $first->lesson_plan_id,
                'present_count' => $presentCount,
                'absent_count'  => $absentCount,
                'absent_roll_nos' => $absentRollsStr,
                'total_count' => $expectedTotal,
                'attendance_pct' => $expectedTotal > 0 ? round(($presentCount / $expectedTotal) * 100, 1) : 0.0,
            ];
        }

        $conductedDetails = [];
        foreach ($logSessions as $s) {
            $topic = trim((string)($s['topic'] ?? ''));
            $expNo = '-';
            $coTag = 'CO1';
            $matchedExpId = null;
            $matchedExpIds = [];

            if (preg_match('/lab\s*exam\s*1|test\s*1|series\s*1/i', $topic)) {
                $expNo = 'Test 1';
                $coTag = 'CO1, CO2';
            } elseif (preg_match('/lab\s*exam\s*2|test\s*2|series\s*2/i', $topic)) {
                $expNo = 'Test 2';
                $coTag = 'CO3, CO4';
            } elseif (preg_match('/open\s*ended/i', $topic)) {
                if (preg_match('/exp(?:eriment)?\.?\s*(\d+)/i', $topic, $m)) {
                    $expNo = 'Exp ' . $m[1] . ' (OE)';
                    $matched = $experiments->where('experiment_no', $m[1]);
                    if ($matched->isNotEmpty()) {
                        $matchedExpId = $matched->first()->id;
                        $matchedExpIds = $matched->pluck('id')->all();
                    }
                } else {
                    $expNo = 'Open Ended';
                }
                $coTag = 'CO4';
            } elseif (preg_match('/repeat|revision/i', $topic)) {
                $expNo = 'Repeat Lab';
                $coTag = 'CO1-CO4';
            } elseif (preg_match_all('/exp(?:eriment)?\.?\s*(\d+)/i', $topic, $allM)) {
                $expNo = 'Exp ' . implode(', ', array_unique($allM[1]));
                $matched = $experiments->whereIn('experiment_no', $allM[1]);
                if ($matched->isNotEmpty()) {
                    $coTag = $matched->pluck('co_tag')->filter()->unique()->implode(', ') ?: 'CO1';
                    $matchedExpId = $matched->first()->id;
                    $matchedExpIds = $matched->pluck('id')->all();
                }
            } else {
                foreach ($experiments as $exp) {
                    $eTitle = strtolower(trim((string)($exp->title ?? '')));
                    if (!empty($eTitle) && strlen($eTitle) >= 6 && str_contains(strtolower($topic), $eTitle)) {
                        $expNo = 'Exp ' . $exp->experiment_no;
                        $coTag = $exp->co_tag ?? 'CO1';
                        $matchedExpId = $exp->id;
                        $matchedExpIds = [$exp->id];
                        break;
                    }
                }
            }

            $conductedDetails[] = [
                'experiment_id' => $matchedExpId,
                'experiment_ids' => $matchedExpIds,
                'experiment_no' => $expNo,
                'title'         => $topic ?: 'Practical Session',
                'co_tag'        => $coTag,
                'date'          => $s['date'],
                'periods'       => $s['periods'],
                'hours_count'   => $s['hours_count'],
                'hours_text'    => $s['hours_text'],
                'batch'         => $s['batch_label'],
                'sub_batch'     => $s['sub_batch'],
                'present_count' => $s['present_count'],
                'absent_count'  => $s['absent_count'],
                'absent_roll_nos' => $s['absent_roll_nos'],
                'total_count'   => $s['total_count'],
                'attendance_pct'=> $s['attendance_pct'],
            ];
        }

        // Sort by Batch (Batch 1 first, then Batch 2, then Whole Class), and chronologically by date ascending
        usort($conductedDetails, function($a, $b) {
            $batchRank = function($item) {
                $sb = (string)($item['sub_batch'] ?? '');
                $b = strtolower((string)($item['batch'] ?? ''));
                if ($sb === '1' || str_contains($b, 'batch 1') || $b === 'b1') return 1;
                if ($sb === '2' || str_contains($b, 'batch 2') || $b === 'b2') return 2;
                return 3;
            };
            $rA = $batchRank($a);
            $rB = $batchRank($b);
            if ($rA !== $rB) return $rA <=> $rB;

            return strcmp((string)($a['date'] ?? ''), (string)($b['date'] ?? ''));
        });

        $batch1SessionsCount = collect($conductedDetails)->filter(function($s) {
            $sb = (string)($s['sub_batch'] ?? '');
            $b = strtolower((string)($s['batch'] ?? ''));
            return $sb === '1' || str_contains($b, 'batch 1') || $b === 'b1';
        })->count();

        $batch2SessionsCount = collect($conductedDetails)->filter(function($s) {
            $sb = (string)($s['sub_batch'] ?? '');
            $b = strtolower((string)($s['batch'] ?? ''));
            return $sb === '2' || str_contains($b, 'batch 2') || $b === 'b2';
        })->count();

        $actualLabHours = $classLogs->map(function($l) {
            return $l->date . '_P' . $l->period;
        })->unique()->count();
        if ($actualLabHours === 0 && count($conductedDetails) > 0) {
            $actualLabHours = count($conductedDetails) * 3;
        }

        $totalExperiments = $experiments->count();
        $allSessionMatchedExpIds = collect($conductedDetails)->pluck('experiment_ids')->flatten()->filter()->unique();
        $markedConductedIds = $experiments->filter(function($e) use ($allExpMarks) {
            return !empty($e->conducted_date) || $allExpMarks->where('practical_experiment_id', $e->id)->isNotEmpty();
        })->pluck('id');

        $allCoveredExpIds = $allSessionMatchedExpIds->merge($markedConductedIds)->unique();
        $conductedCount = $experiments->isEmpty()
            ? count($conductedDetails)
            : min($totalExperiments, $allCoveredExpIds->count());
        $coveragePct = $totalExperiments > 0 ? min(100, round(($conductedCount / $totalExperiments) * 100)) : 0;

        $cleanedBatch = preg_replace('/^([A-Z]+)_(\d{4})_(\d{4})$/', '$1 ($2-$3)', $batchSubject->classroom_id ?? '');
        $branch = explode('_', $batchSubject->classroom_id ?? '')[0] ?? 'Engineering';
        $deptMap = [
            'CT' => 'Computer Engineering',
            'EL' => 'Electronics Engineering',
            'ME' => 'Mechanical Engineering',
            'CE' => 'Civil Engineering',
            'EE' => 'Electrical & Electronics Engineering',
            'AU' => 'Automobile Engineering',
        ];
        $fullDepartment = $deptMap[$branch] ?? ($branch . ' Department');

        $assignedStaffList = $batchSubject->getAssignedFacultyList();
        $facultyNames = $batchSubject->getAssignedFacultyNames();

        return view('classroom_practical_experiments_print', compact(
            'batchSubject', 'students', 'conductedDetails', 'totalExperiments',
            'conductedCount', 'actualLabHours', 'coveragePct', 'cleanedBatch', 'fullDepartment',
            'batch1SessionsCount', 'batch2SessionsCount', 'batch1StudentCount', 'batch2StudentCount',
            'assignedStaffList', 'facultyNames'
        ));
    }

    /**
     * Print Individual Student Practical Evaluation & Attendance Record (Revision 2021).
     */
    public function printStudentReport($batchSubjectId, $regNo = null)
    {
        $batchSubject = BatchSubject::with(['classroom', 'courseFile'])->findOrFail($batchSubjectId);

        // Sync practical experiments with logs
        AttendanceController::syncPracticalExperimentsWithLogs($batchSubjectId);

        $regNo = $regNo ?: request('reg_no') ?: request('regNo');
        if ($regNo) {
            $regNo = urldecode(trim((string)$regNo));
        }

        $student = Student::where('reg_no', $regNo)
            ->orWhere('sbte_reg_no', $regNo)
            ->firstOrFail();

        $experiments = PracticalExperiment::where('batch_subject_id', $batchSubjectId)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED) ASC, experiment_no ASC')
            ->get();
        $expIds = $experiments->pluck('id')->toArray();
        $totalExperiments = $experiments->count();

        // Student marks
        $allExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $expIds)
            ->where('reg_no', $student->reg_no)
            ->get();

        // Conducted experiments identification across class
        $allClassExpMarks = PracticalExperimentMark::whereIn('practical_experiment_id', $expIds)
            ->where('total_mark', '>', 0)
            ->get();
        $conductedExpIds = $experiments->filter(function($e) use ($allClassExpMarks) {
            return !empty($e->conducted_date) || $allClassExpMarks->where('practical_experiment_id', $e->id)->count() > 0;
        })->pluck('id')->unique();
        $conductedCount = $conductedExpIds->count();
        $totalCompletedExps = ($conductedCount > 0) ? $conductedCount : ($totalExperiments > 0 ? $totalExperiments : 1);

        // Class logs for attendance tracking
        $classLogs = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubjectId)
            ->orderBy('date', 'desc')
            ->get();

        $batchUniqueSlots = ['1' => [], '2' => [], 'Whole' => []];
        $allUniqueSlots = [];
        $studentPresentSlots = [];

        foreach ($classLogs as $log) {
            $slotKey = $log->date . '_P' . $log->period;
            $allUniqueSlots[$slotKey] = true;
            $sb = (string)($log->sub_batch ?? 'Whole');
            if ($sb === '1' || $sb === 1) {
                $batchUniqueSlots['1'][$slotKey] = true;
            } elseif ($sb === '2' || $sb === 2) {
                $batchUniqueSlots['2'][$slotKey] = true;
            } else {
                $batchUniqueSlots['Whole'][$slotKey] = true;
            }

            $pList = json_decode($log->present_students ?? '[]', true) ?: [];
            if (is_array($pList) && in_array($student->reg_no, $pList)) {
                $studentPresentSlots[$slotKey] = true;
            }
        }

        $b1Scheduled = count($batchUniqueSlots['1']) + count($batchUniqueSlots['Whole']);
        $b2Scheduled = count($batchUniqueSlots['2']) + count($batchUniqueSlots['Whole']);
        $wholeScheduled = count($allUniqueSlots);

        $assignedBatch = \App\Models\R26StudentLabBatch::where('batch_subject_id', $batchSubjectId)
            ->where('reg_no', $student->reg_no)
            ->value('lab_batch');
        if ($assignedBatch) {
            $labBatch = (string)$assignedBatch;
        } elseif ($batchSubject->lab_batch_cutoff && $student->roll_no !== null) {
            $labBatch = ((int)$student->roll_no <= (int)$batchSubject->lab_batch_cutoff) ? '1' : '2';
        } elseif ($batchSubject->lab_batch_mode === 'full') {
            $labBatch = '1';
        } else {
            $labBatch = '1';
        }

        if ($batchSubject->subject_type === 'Theory') {
            $totalForStudent = $wholeScheduled ?: $classLogs->count();
        } elseif ($labBatch === '1') {
            $totalForStudent = $b1Scheduled > 0 ? $b1Scheduled : ($wholeScheduled ?: $classLogs->count());
        } elseif ($labBatch === '2') {
            $totalForStudent = $b2Scheduled > 0 ? $b2Scheduled : ($wholeScheduled ?: $classLogs->count());
        } else {
            $totalForStudent = $wholeScheduled ?: $classLogs->count();
        }

        $rawPresent = count($studentPresentSlots);
        $presentClasses = min($totalForStudent, $rawPresent);
        $logAttPct = $totalForStudent > 0 ? round(($presentClasses / $totalForStudent) * 100, 2) : 0.0;

        // Authoritative attendance: subject_official_attendances (override/TEAMS) > student_attendance > class_logs
        $offRec = \App\Models\SubjectOfficialAttendance::where('batch_subject_id', $batchSubjectId)
            ->where(function ($q) use ($student) {
                $q->where('reg_no', $student->reg_no);
                if (!empty($student->sbte_reg_no)) {
                    $q->orWhere('reg_no', $student->sbte_reg_no);
                }
            })
            ->first();

        if ($offRec && ($offRec->override_percentage !== null || $offRec->teams_percentage !== null || $offRec->final_percentage !== null)) {
            $attendancePercentage = (float)$offRec->final_percentage;
            $suggestedAttendance = (float)$offRec->final_mark;
        } else {
            $stOfficial = DB::table('student_attendance')
                ->where('reg_no', $student->reg_no)
                ->where('subject_code', $batchSubject->subject_code)
                ->get();
            if ($stOfficial->isNotEmpty()) {
                if ($batchSubject->subject_type !== 'Theory' && ($batchSubject->lab_batch_mode === 'split' || !empty($labBatch))) {
                    $stFiltered = $stOfficial->filter(function($att) use ($labBatch) {
                        $sb = (string)($att->sub_batch ?? 'Whole');
                        if ($sb === $labBatch || $sb === 'Whole') return true;
                        return in_array($att->status, ['Present', 'Late']);
                    });
                    if ($stFiltered->isNotEmpty()) {
                        $stOfficial = $stFiltered;
                    }
                }
                $offTot = $stOfficial->count();
                $offPres = $stOfficial->whereIn('status', ['Present', 'Late'])->count();
                $attendancePercentage = ($offTot > 0) ? round(($offPres / $offTot) * 100, 2) : 0.0;
            } else {
                $attendancePercentage = $logAttPct;
            }
            $suggestedAttendance = \App\Services\AttainmentService::calculateR21AttendanceMark($attendancePercentage, 15.0);
        }

        // Practical Evaluation summary
        $eval = PracticalEvaluation::where('batch_subject_id', $batchSubjectId)
            ->where('reg_no', $student->reg_no)
            ->first();

        $microProject = $eval ? (float)$eval->micro_project : 0.00;
        $openEndedTopic = $eval ? ($eval->open_ended_topic ?: ($eval->open_ended_project_topic ?: '')) : '';
        $hasAttOverride = ($offRec && $offRec->override_percentage !== null);
        $attendanceMarks = $hasAttOverride
            ? $suggestedAttendance
            : (($eval && $eval->attendance_marks !== null && $eval->attendance_marks !== '') ? (float)$eval->attendance_marks : $suggestedAttendance);

        $boardExam = $eval ? ($eval->board_exam_marks !== null ? $eval->board_exam_marks : null) : null;
        if ($boardExam === null) {
            $bGrade = DB::table('student_board_grades')
                ->where('reg_no', $student->reg_no)
                ->where('subject_code', $batchSubject->subject_code)
                ->value('grade');
            if ($bGrade) {
                $boardExam = $bGrade;
            }
        }

        // Tests
        $tests = PracticalTest::where('batch_subject_id', $batchSubjectId)->get();
        $testIds = $tests->pluck('id')->toArray();
        $testMarks = PracticalTestMark::whereIn('practical_test_id', $testIds)
            ->where('reg_no', $student->reg_no)
            ->get();

        $t1 = $tests->where('test_name', 'Test 1')->first();
        $t2 = $tests->where('test_name', 'Test 2')->first();
        $scoreT1 = $t1 ? (float)$testMarks->where('practical_test_id', $t1->id)->sum('marks_obtained') : 0.0;
        $scoreT2 = $t2 ? (float)$testMarks->where('practical_test_id', $t2->id)->sum('marks_obtained') : 0.0;
        $avgTests = round(($scoreT1 + $scoreT2) / 2, 2);

        // Lab Batch
        $labBatch = DB::table('r26_student_lab_batches')
            ->where('batch_subject_id', $batchSubjectId)
            ->where('reg_no', $student->reg_no)
            ->value('lab_batch');
        if (empty($labBatch) && $batchSubject->lab_batch_cutoff && $student->roll_no !== null) {
            $labBatch = ((int)$student->roll_no <= (int)$batchSubject->lab_batch_cutoff) ? '1' : '2';
        }

        // Detailed experiment log list
        $expRecords = [];
        $sumRough = 0; $sumFair = 0; $sumObs = 0; $sumProc = 0; $sumViva = 0; $sumTotal = 0;
        $gradedCount = 0;
        $attendedCount = 0;

        foreach ($experiments as $exp) {
            $mark = $allExpMarks->where('practical_experiment_id', $exp->id)->first();
            $hasScore = $mark && (
                (float)$mark->total_mark > 0 ||
                (float)$mark->rough_record > 0 ||
                (float)$mark->fair_record > 0 ||
                (float)$mark->prerequisites > 0 ||
                (float)$mark->work_done > 0 ||
                (float)$mark->result > 0
            );

            // Determine attendance and date for this experiment
            $evalDate = ($mark && !empty($mark->evaluation_date)) ? (string)$mark->evaluation_date : null;
            $isAttended = false;

            if ($evalDate) {
                $isAttended = true;
            } else {
                // Check class log matching
                $expNo = trim((string)$exp->experiment_no);
                $expTitle = strtolower(trim((string)($exp->title ?? '')));
                foreach ($classLogs as $l) {
                    $pList = json_decode($l->present_students ?? '[]', true) ?: [];
                    if (!in_array($student->reg_no, $pList)) continue;

                    $t = trim((string)($l->topics_covered ?? ''));
                    $matched = false;
                    if (preg_match('/\b(?:exp|experiment|ex|expt)\.?\s*#?\s*0*' . preg_quote($expNo, '/') . '\b/i', $t)) {
                        $matched = true;
                    } elseif (preg_match('/\b(?:exp|experiment|ex|expt|experiments|expts)s?\.?\s*#?([0-9\s,&-]+)/i', $t, $mList)) {
                        $nums = preg_split('/[\s,&-]+/', $mList[1]);
                        if (in_array($expNo, array_map('trim', $nums))) $matched = true;
                    } elseif (!empty($expTitle) && strlen($expTitle) >= 6 && str_contains(strtolower($t), $expTitle)) {
                        $matched = true;
                    } elseif (!empty($exp->conducted_date) && $l->date === $exp->conducted_date) {
                        $matched = true;
                    }

                    if ($matched) {
                        $isAttended = true;
                        $evalDate = $l->date;
                        break;
                    }
                }
            }

            if ($hasScore) {
                $isAttended = true;
                if (!$evalDate && $exp->conducted_date) $evalDate = $exp->conducted_date;
            }

            if ($isAttended) $attendedCount++;

            $rMark = $hasScore ? (float)$mark->rough_record : 0.0;
            $fMark = $hasScore ? (float)$mark->fair_record : 0.0;
            $oMark = $hasScore ? (float)$mark->prerequisites : 0.0;
            $pMark = $hasScore ? (float)$mark->work_done : 0.0;
            $vMark = $hasScore ? (float)$mark->result : 0.0;
            $tMark = $hasScore ? (float)$mark->total_mark : 0.0;

            if ($hasScore) {
                $sumRough += $rMark;
                $sumFair  += $fMark;
                $sumObs   += $oMark;
                $sumProc  += $pMark;
                $sumViva  += $vMark;
                $sumTotal += $tMark;
                $gradedCount++;
            }

            $expRecords[] = [
                'experiment_no'   => $exp->experiment_no,
                'title'           => $exp->title,
                'co_tag'          => $exp->co_tag ?: 'CO1',
                'conducted_date'  => $exp->conducted_date,
                'evaluation_date' => $evalDate,
                'is_attended'     => $isAttended,
                'has_score'       => $hasScore,
                'rough_record'    => $rMark,
                'fair_record'     => $fMark,
                'obs_prep'        => $oMark,
                'proc_punct'      => $pMark,
                'viva_voce'       => $vMark,
                'total_mark'      => $tMark,
            ];
        }

        // Consolidated averages across all conducted experiments (consistent criteria)
        $totalDivisor = max($totalCompletedExps, $attendedCount, 1);
        $avgRoughRecord = round($sumRough / $totalDivisor, 2);
        $avgFairRecord  = round($sumFair / $totalDivisor, 2);
        $avgObsPrep     = round($sumObs / $totalDivisor, 2);
        $avgProcPunct   = round($sumProc / $totalDivisor, 2);
        $avgVivaVoce    = round($sumViva / $totalDivisor, 2);
        $avgLabWork     = round($avgRoughRecord + $avgFairRecord + $avgObsPrep + $avgProcPunct + $avgVivaVoce, 2);

        // Direct 37.5 manual override check (Revision 2021 Virtual Lab)
        $hasDirectLabWork = ($eval && $eval->lab_work_marks !== null && $eval->lab_work_marks !== '');
        if ($hasDirectLabWork) {
            $avgLabWork = (float)$eval->lab_work_marks;
            if ($avgLabWork > 0) {
                $avgRoughRecord = round($avgLabWork * (5.0 / 37.5), 2);
                $avgFairRecord  = round($avgLabWork * (7.5 / 37.5), 2);
                $avgObsPrep     = round($avgLabWork * (7.5 / 37.5), 2);
                $avgProcPunct   = round($avgLabWork * (7.5 / 37.5), 2);
                $avgVivaVoce    = round($avgLabWork - ($avgRoughRecord + $avgFairRecord + $avgObsPrep + $avgProcPunct), 2);
            } else {
                $avgRoughRecord = 0.0; $avgFairRecord = 0.0; $avgObsPrep = 0.0; $avgProcPunct = 0.0; $avgVivaVoce = 0.0;
            }
        }

        // Total Internal CIA (Max 75 - Whole Number)
        $totalInternal = (int)round($avgLabWork + $microProject + $avgTests + $attendanceMarks);

        // ESE and Final Results calculation
        $eseDisplay = '-';
        $finalResultDisplay = '-';
        $eseNumeric = null;
        if ($boardExam !== null) {
            if (is_numeric($boardExam)) {
                $eseNumeric = (float)$boardExam;
                $eseDisplay = number_format($eseNumeric, 1) . ' / 50';
                $totalScore = $totalInternal + $eseNumeric;
                $pct = ($totalScore / 125) * 100;
                $grade = $pct >= 90 ? 'S' : ($pct >= 80 ? 'A' : ($pct >= 70 ? 'B' : ($pct >= 60 ? 'C' : ($pct >= 50 ? 'D' : ($pct >= 40 ? 'E' : 'F')))));
                $finalResultDisplay = number_format($totalScore, 1) . " / 125 (Grade {$grade})";
            } else {
                $gradeLetter = strtoupper(trim($boardExam));
                $eseDisplay = "Grade {$gradeLetter}";
                $finalResultDisplay = "Grade {$gradeLetter}";
            }
        }

        $branchMap = [
            'EL' => 'Electronics Engineering',
            'CE' => 'Civil Engineering',
            'ME' => 'Mechanical Engineering',
            'EE' => 'Electrical & Electronics Engineering',
            'EEE' => 'Electrical & Electronics Engineering',
            'CH' => 'Chemical Engineering',
            'CS' => 'Computer Engineering',
            'CT' => 'Computer Engineering',
            'AU' => 'Automobile Engineering',
        ];
        $branchKey = strtoupper(explode('_', $batchSubject->classroom_id)[0] ?? '');
        $fullDepartment = $branchMap[$branchKey] ?? ($branchKey . ' Department');
        $cleanedBatch = preg_replace('/^([A-Z]+)_(\d{4})_(\d{4})$/', '$1 ($2-$3)', $batchSubject->classroom_id ?? '');

        $assignedStaffList = $batchSubject->getAssignedFacultyList();
        $facultyNames = $batchSubject->getAssignedFacultyNames();

        return view('classroom_practical_student_report_print', compact(
            'batchSubject',
            'student',
            'fullDepartment',
            'cleanedBatch',
            'labBatch',
            'totalExperiments',
            'conductedCount',
            'totalCompletedExps',
            'attendedCount',
            'gradedCount',
            'expRecords',
            'sumRough',
            'sumFair',
            'sumObs',
            'sumProc',
            'sumViva',
            'sumTotal',
            'avgRoughRecord',
            'avgFairRecord',
            'avgObsPrep',
            'avgProcPunct',
            'avgVivaVoce',
            'avgLabWork',
            'microProject',
            'openEndedTopic',
            'attendanceMarks',
            'presentClasses',
            'totalForStudent',
            'attendancePercentage',
            'scoreT1',
            'scoreT2',
            'avgTests',
            'totalInternal',
            'boardExam',
            'eseDisplay',
            'finalResultDisplay',
            'assignedStaffList',
            'facultyNames'
        ));
    }
}
