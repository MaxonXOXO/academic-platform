<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\BatchSubject;
use App\Models\SubjectStaffAssignment;
use App\Models\Student;
use App\Models\LessonPlan;

class AttendanceController extends Controller
{
    /**
     * Render the standalone attendance log page.
     */
    public function viewPage()
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return redirect('/login')->with('error', 'Unauthorized access.');
        }

        return view('attendance_log');
    }

    /**
     * Get list of active subjects/batches for the logged-in staff member.
     * Filtered to show only assigned subjects for active classes.
     */
    public function getActiveSubjects(Request $request)
    {
        $staffMobile = Session::get('userId');
        $role = Session::get('userRole');

        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $userBranch = Session::get('userBranch');
        $assignedIds = SubjectStaffAssignment::where('staff_mobile_no', $staffMobile)->pluck('batch_subject_id');

        if ($assignedIds->isNotEmpty()) {
            $querySubjects = BatchSubject::whereIn('id', $assignedIds);
        } elseif (in_array($role, ['HOD', 'Workshop Superintendent', 'Principal'])) {
            // Fallback for HOD/Principal without explicit subject assignments: fetch subjects in branch/all
            $querySubjects = BatchSubject::query();
            if ($userBranch && $role === 'HOD') {
                $querySubjects->where('classroom_id', 'LIKE', strtoupper($userBranch) . '%');
            }
        } else {
            $querySubjects = BatchSubject::whereRaw('1 = 0');
        }

        $allSubjects = $querySubjects->orderBy('classroom_id', 'asc')
            ->orderBy('semester', 'asc')
            ->get();

        $status = $request->query('status', 'active');

        // Filter based on status ('active', 'historical', or 'all')
        $filteredSubjects = $allSubjects->filter(function ($subj) use ($status) {
            $batch = \App\Models\ClassManagement::where('classroom_id', $subj->classroom_id)->first();
            if (!$batch) {
                $batch = \App\Models\R26ClassManagement::where('classroom_id', $subj->classroom_id)->first();
            }
            if (!$batch) return false;

            $currentSem = (int) $batch->current_semester;
            $subjectSem = (int) $subj->semester;

            if ($status === 'all') {
                return true;
            } elseif ($status === 'historical') {
                return $currentSem > 6 || $subjectSem < $currentSem;
            } elseif ($status === 'upcoming') {
                return $currentSem <= 6 && $subjectSem > $currentSem;
            } else {
                // Active: strictly the current active ongoing semester for this batch
                return $currentSem <= 6 && $subjectSem === $currentSem;
            }
        })->values();

        return response()->json([
            'status' => 'SUCCESS',
            'subjects' => $filteredSubjects
        ]);
    }

    /**
     * Get students and lesson plans for a specific subject/batch.
     */
    public function getSubjectDetails($id)
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $batchSubject = BatchSubject::findOrFail($id);

        $isPracticum = (stripos($batchSubject->subject_type ?? '', 'practicum') !== false) ||
                       (stripos($batchSubject->subject_name ?? '', 'practicum') !== false) ||
                       \App\Models\R26PracticumCourseFile::where('batch_subject_id', $id)->exists();

        if ($isPracticum) {
            $practicumFile = \App\Models\R26PracticumCourseFile::firstOrCreate(
                ['batch_subject_id' => $id],
                [
                    'course_code' => $batchSubject->subject_code,
                    'course_title' => $batchSubject->subject_name,
                    'contact_hours' => 90,
                    'lecture_hours' => 45,
                    'practical_hours' => 45,
                    'cie_marks' => 40,
                    'ese_marks' => 60,
                    'semester' => $batchSubject->semester ?? 1,
                    'subject_type' => 'practicum',
                    'syllabus_revision_code' => 'R26'
                ]
            );

            $lpCount = LessonPlan::where('batch_subject_id', $id)->count();
            if ($lpCount < 90) {
                (new \App\Http\Controllers\R26VirtualClassroomPracticumController)->generate90HourLessonPlan($batchSubject, $practicumFile);
            }
        }

        // Fetch students ordered by roll number, then name
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->where(function($q) {
                $q->where('status', 'Approved')->orWhere('status', 'Active');
            })
            ->where(function($q) {
                $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
            })
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'roll_no']);

        // Fetch lesson plans for dropdown selection (ordered by day_no, then id)
        $lessonPlans = LessonPlan::where('batch_subject_id', $id)
            ->orderBy('day_no', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'day_no', 'topic_content', 'co_id', 'status', 'mode', 'pedagogy']);

        $lastLogCount = DB::table('class_logs_attendance')->where('batch_subject_id', $id)->count();
        $hasLessonPlans = LessonPlan::where('batch_subject_id', $id)->exists();

        // Fetch practical experiments if practical/lab subject
        $practicalExperiments = \App\Models\PracticalExperiment::where('batch_subject_id', $id)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED), experiment_no ASC')
            ->get(['id', 'experiment_no', 'title', 'co_tag', 'conducted_date']);

        $nextLogSlNo = ($lastLogCount > 0 || $hasLessonPlans || $practicalExperiments->isNotEmpty()) ? ($lastLogCount + 1) : 0;

        // Fetch lab batch assignments from r26_student_lab_batches
        $labBatches = \App\Models\R26StudentLabBatch::where('batch_subject_id', $id)->pluck('lab_batch', 'reg_no');
        if ($labBatches->isEmpty()) {
            $siblingIds = BatchSubject::where('classroom_id', $batchSubject->classroom_id)
                ->where('semester', $batchSubject->semester)
                ->where('id', '!=', $id)
                ->pluck('id');
            if ($siblingIds->isNotEmpty()) {
                $labBatches = \App\Models\R26StudentLabBatch::whereIn('batch_subject_id', $siblingIds)->pluck('lab_batch', 'reg_no');
            }
        }

        // Attach normalized lab_batch to each student
        $students = $students->map(function($s) use ($labBatches) {
            $b = $labBatches->get($s->reg_no);
            if ($b !== null) {
                $bNorm = ($b === '1' || $b === 'Batch 1' || $b === 'Batch A') ? '1' : (($b === '2' || $b === 'Batch 2' || $b === 'Batch B') ? '2' : $b);
                $s->lab_batch = $bNorm;
                $s->lab_batch_label = ($bNorm === '1') ? 'Batch 1' : (($bNorm === '2') ? 'Batch 2' : $b);
            } else {
                $s->lab_batch = null;
                $s->lab_batch_label = 'Unassigned';
            }
            return $s;
        });

        $labMode = $batchSubject->lab_batch_mode ?: 'split';
        $b1Students = $students->filter(fn($s) => $s->lab_batch === '1')->values();
        $b2Students = $students->filter(fn($s) => $s->lab_batch === '2')->values();

        $b1Rolls = $b1Students->pluck('roll_no')->filter(fn($r) => $r !== null)->sort()->values()->all();
        $b2Rolls = $b2Students->pluck('roll_no')->filter(fn($r) => $r !== null)->sort()->values()->all();

        $b1Range = !empty($b1Rolls) ? ($b1Rolls[0] . '-' . end($b1Rolls)) : ($b1Students->count() > 0 ? ('1-' . $b1Students->count()) : '-');
        $b2Range = !empty($b2Rolls) ? ($b2Rolls[0] . '-' . end($b2Rolls)) : ($b2Students->count() > 0 ? (($b1Students->count() + 1) . '+') : '-');

        $batchSplitSummary = [
            'mode' => $labMode,
            'cutoff' => $batchSubject->lab_batch_cutoff,
            'is_configured' => $labBatches->isNotEmpty() || $batchSubject->lab_batch_cutoff !== null,
            'b1_count' => $b1Students->count(),
            'b2_count' => $b2Students->count(),
            'b1_range' => $b1Range,
            'b2_range' => $b2Range,
            'total_students' => $students->count(),
        ];

        return response()->json([
            'status' => 'SUCCESS',
            'is_practicum' => (bool)$isPracticum,
            'students' => $students,
            'lesson_plans' => $lessonPlans,
            'experiments' => $practicalExperiments,
            'classroom_id' => $batchSubject->classroom_id,
            'subject_type' => $batchSubject->subject_type,
            'syllabus_revision_code' => $batchSubject->syllabus_revision_code,
            'lab_batch_mode' => $labMode,
            'lab_batch_cutoff' => $batchSubject->lab_batch_cutoff,
            'batch_split_summary' => $batchSplitSummary,
            'last_log_sl_no' => $lastLogCount,
            'next_log_sl_no' => $nextLogSlNo
        ]);
    }

    /**
     * Get lab batch setup details for modal/configuration.
     */
    public function getLabBatchSetup($id)
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $batchSubject = BatchSubject::findOrFail($id);

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->where(function($q) {
                $q->where('status', 'Approved')->orWhere('status', 'Active');
            })
            ->where(function($q) {
                $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
            })
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'roll_no']);

        $labBatches = \App\Models\R26StudentLabBatch::where('batch_subject_id', $id)->pluck('lab_batch', 'reg_no');
        if ($labBatches->isEmpty()) {
            $siblingIds = BatchSubject::where('classroom_id', $batchSubject->classroom_id)
                ->where('semester', $batchSubject->semester)
                ->where('id', '!=', $id)
                ->pluck('id');
            if ($siblingIds->isNotEmpty()) {
                $labBatches = \App\Models\R26StudentLabBatch::whereIn('batch_subject_id', $siblingIds)->pluck('lab_batch', 'reg_no');
            }
        }

        $studentList = $students->map(function($s) use ($labBatches) {
            $b = $labBatches->get($s->reg_no);
            $bNorm = ($b === '1' || $b === 'Batch 1' || $b === 'Batch A') ? '1' : (($b === '2' || $b === 'Batch 2' || $b === 'Batch B') ? '2' : $b);
            return [
                'reg_no' => $s->reg_no,
                'name' => $s->name,
                'roll_no' => $s->roll_no,
                'lab_batch' => $bNorm ?: '1',
            ];
        });

        return response()->json([
            'status' => 'SUCCESS',
            'subject_id' => $batchSubject->id,
            'subject_name' => $batchSubject->subject_name,
            'classroom_id' => $batchSubject->classroom_id,
            'semester' => $batchSubject->semester,
            'lab_batch_mode' => $batchSubject->lab_batch_mode ?: 'split',
            'lab_batch_cutoff' => $batchSubject->lab_batch_cutoff,
            'is_configured' => $labBatches->isNotEmpty() || $batchSubject->lab_batch_cutoff !== null,
            'total_students' => $students->count(),
            'students' => $studentList,
        ]);
    }

    /**
     * Save practical lab batch division (Full vs Split, cutoff roll, or individual assignments).
     */
    public function saveLabBatchAssignments(Request $request, $subjectId)
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $mode = $request->input('mode', 'split'); // 'full' or 'split'
        $cutoffRoll = $request->input('cutoff_roll'); // e.g. 25
        $applyToClassroom = (bool)$request->input('apply_to_classroom', true);
        $assignments = $request->input('assignments'); // optional array of { reg_no, lab_batch }

        $targetSubjectIds = [$batchSubject->id];
        if ($applyToClassroom) {
            $siblingIds = BatchSubject::where('classroom_id', $batchSubject->classroom_id)
                ->where('semester', $batchSubject->semester)
                ->pluck('id')
                ->toArray();
            $targetSubjectIds = array_unique(array_merge($targetSubjectIds, $siblingIds));
        }

        // Update mode & cutoff on target batch_subjects
        BatchSubject::whereIn('id', $targetSubjectIds)->update([
            'lab_batch_mode' => $mode,
            'lab_batch_cutoff' => ($cutoffRoll !== null && $cutoffRoll !== '') ? (int)$cutoffRoll : null,
        ]);

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->where(function($q) {
                $q->where('status', 'Approved')->orWhere('status', 'Active');
            })
            ->where(function($q) {
                $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
            })
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'roll_no']);

        foreach ($targetSubjectIds as $tId) {
            if ($mode === 'full') {
                // Delete split assignments or assign 'Whole'
                \App\Models\R26StudentLabBatch::where('batch_subject_id', $tId)->delete();
            } elseif (!empty($assignments) && is_array($assignments)) {
                // Explicit student assignment map
                foreach ($assignments as $item) {
                    $reg = $item['reg_no'] ?? null;
                    $b = $item['lab_batch'] ?? '1';
                    if ($reg) {
                        \App\Models\R26StudentLabBatch::updateOrCreate(
                            ['batch_subject_id' => $tId, 'reg_no' => $reg],
                            ['lab_batch' => $b]
                        );
                    }
                }
            } elseif ($cutoffRoll) {
                // Cutoff roll number split
                $cutoff = (int)$cutoffRoll;
                foreach ($students as $s) {
                    $b = ($s->roll_no !== null && (int)$s->roll_no <= $cutoff) ? '1' : '2';
                    \App\Models\R26StudentLabBatch::updateOrCreate(
                        ['batch_subject_id' => $tId, 'reg_no' => $s->reg_no],
                        ['lab_batch' => $b]
                    );
                }
            } else {
                // Auto 50/50 split
                $mid = (int)ceil($students->count() / 2);
                foreach ($students as $idx => $s) {
                    $b = ($idx < $mid) ? '1' : '2';
                    \App\Models\R26StudentLabBatch::updateOrCreate(
                        ['batch_subject_id' => $tId, 'reg_no' => $s->reg_no],
                        ['lab_batch' => $b]
                    );
                }
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Lab batch configuration saved successfully!' . ($applyToClassroom ? ' Applied to ' . count($targetSubjectIds) . ' subjects.' : '')
        ]);
    }

    /**
     * Check if attendance has already been recorded for a session/slot.
     */
    public function checkSessionAttendance(Request $request)
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $batchSubjectId = $request->input('batch_subject_id');
        $date = $request->input('date');
        $periodsParam = $request->input('periods');
        $subBatch = $request->input('sub_batch', 'Whole');

        if (!$batchSubjectId || !$date) {
            return response()->json(['status' => 'ERROR', 'message' => 'Missing required parameters.'], 400);
        }

        $periods = [];
        if (is_array($periodsParam)) {
            $periods = array_map('intval', $periodsParam);
        } elseif (!empty($periodsParam)) {
            $periods = array_map('intval', explode(',', $periodsParam));
        }

        $query = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubjectId)
            ->where('date', $date)
            ->where('sub_batch', $subBatch);

        if (!empty($periods)) {
            $query->whereIn('period', $periods);
        }

        $existingLogs = $query->orderBy('id', 'asc')->get();

        if ($existingLogs->isEmpty()) {
            return response()->json([
                'status' => 'SUCCESS',
                'exists' => false,
                'has_existing' => false,
                'present_students' => [],
                'absent_students' => [],
                'message' => 'No prior attendance recorded for this session.'
            ]);
        }

        // Find the first log with present or absent students populated
        $attLog = $existingLogs->first(function ($l) {
            $p = json_decode($l->present_students ?? '[]', true);
            $a = json_decode($l->absent_students ?? '[]', true);
            return (!empty($p) || !empty($a));
        }) ?: $existingLogs->first();

        $presentStudents = json_decode($attLog->present_students ?? '[]', true) ?: [];
        $absentStudents = json_decode($attLog->absent_students ?? '[]', true) ?: [];
        $topics = $existingLogs->pluck('topics_covered')->filter()->unique()->values()->all();

        return response()->json([
            'status' => 'SUCCESS',
            'exists' => true,
            'has_existing' => true,
            'present_students' => $presentStudents,
            'absent_students' => $absentStudents,
            'existing_topics' => $topics,
            'entries_count' => $existingLogs->count(),
            'message' => 'Attendance for this timetable session is already recorded.'
        ]);
    }

    /**
     * Save the Class Log and Attendance data.
     * Supports multiple experiments on the same date/slot sharing session attendance without multiplying hours.
     */
    public function saveAttendance(Request $request)
    {
        $role = Session::get('userRole');
        $recordedBy = Session::get('userId');
        if (!$role || $role === 'Student' || !$recordedBy) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'batch_subject_id' => 'required|exists:batch_subjects,id',
            'date' => 'required|date',
            'periods' => 'required|array|min:1',
            'periods.*' => 'integer|min:1|max:7',
            'lesson_plan_id' => 'nullable|integer',
            'practical_experiment_id' => 'nullable|integer',
            'practical_experiment_ids' => 'nullable|array',
            'practical_experiment_ids.*' => 'integer',
            'topics_covered' => 'required|string',
            'present_students' => 'nullable|array',
            'absent_students' => 'nullable|array',
            'sub_batch' => 'nullable|string|in:Whole,1,2',
            'log_id' => 'nullable|integer',
            'log_ids' => 'nullable',
            'is_additional_log' => 'nullable|boolean',
        ]);

        $subBatch = $request->input('sub_batch', 'Whole');
        $submittedTopics = trim($request->topics_covered);
        $isAdditionalLog = $request->boolean('is_additional_log');
        $explicitLogId = $request->input('log_id');
        $explicitLogIds = $request->input('log_ids');
        if (!empty($explicitLogIds) && !is_array($explicitLogIds)) {
            $explicitLogIds = array_map('intval', explode(',', (string)$explicitLogIds));
        } elseif (!empty($explicitLogIds) && is_array($explicitLogIds)) {
            $explicitLogIds = array_map('intval', $explicitLogIds);
        } else {
            $explicitLogIds = [];
        }
        if ($explicitLogId && empty($explicitLogIds)) {
            $explicitLogIds = [(int)$explicitLogId];
        }

        // Look for existing session attendance if not explicitly supplied
        $presentStudents = $request->present_students;
        $absentStudents = $request->absent_students;

        if (empty($presentStudents) && empty($absentStudents)) {
            $existingSessionLog = DB::table('class_logs_attendance')
                ->where('batch_subject_id', $request->batch_subject_id)
                ->where('date', $request->date)
                ->whereIn('period', $request->periods)
                ->where('sub_batch', $subBatch)
                ->whereNotNull('present_students')
                ->first();

            if ($existingSessionLog) {
                $presentStudents = json_decode($existingSessionLog->present_students, true) ?: [];
                $absentStudents = json_decode($existingSessionLog->absent_students, true) ?: [];
            }
        }

        DB::transaction(function () use ($request, $recordedBy, $subBatch, $submittedTopics, $isAdditionalLog, $explicitLogIds, $presentStudents, $absentStudents) {
            if (!empty($explicitLogIds)) {
                // Delete any logs from this edited session whose periods were unselected
                DB::table('class_logs_attendance')
                    ->whereIn('id', $explicitLogIds)
                    ->whereNotIn('period', $request->periods)
                    ->delete();

                // Update surviving logs from this edited session
                DB::table('class_logs_attendance')
                    ->whereIn('id', $explicitLogIds)
                    ->whereIn('period', $request->periods)
                    ->update([
                        'date' => $request->date,
                        'sub_batch' => $subBatch,
                        'lesson_plan_id' => $request->lesson_plan_id,
                        'topics_covered' => $submittedTopics,
                        'present_students' => json_encode($presentStudents ?? []),
                        'absent_students' => json_encode($absentStudents ?? []),
                        'recorded_by' => $recordedBy,
                        'updated_at' => now(),
                    ]);

                // Ensure all requested periods exist in database
                $survivingLoggedPeriods = DB::table('class_logs_attendance')
                    ->whereIn('id', $explicitLogIds)
                    ->pluck('period')
                    ->toArray();

                foreach ($request->periods as $period) {
                    if (!in_array($period, $survivingLoggedPeriods)) {
                        DB::table('class_logs_attendance')->insert([
                            'batch_subject_id' => $request->batch_subject_id,
                            'date' => $request->date,
                            'period' => $period,
                            'lesson_plan_id' => $request->lesson_plan_id,
                            'topics_covered' => $submittedTopics,
                            'present_students' => json_encode($presentStudents ?? []),
                            'absent_students' => json_encode($absentStudents ?? []),
                            'sub_batch' => $subBatch,
                            'recorded_by' => $recordedBy,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                return;
            }

            foreach ($request->periods as $period) {

                // Check for existing entries on this date, period, and batch
                $existingLogs = DB::table('class_logs_attendance')
                    ->where('batch_subject_id', $request->batch_subject_id)
                    ->where('date', $request->date)
                    ->where('period', $period)
                    ->where('sub_batch', $subBatch)
                    ->get();

                // Check if any existing log has the matching topic, lesson plan, or experiment
                $matchingLog = $existingLogs->first(function ($l) use ($request, $submittedTopics) {
                    if ($request->lesson_plan_id && $l->lesson_plan_id == $request->lesson_plan_id) return true;
                    if (strcasecmp(trim($l->topics_covered ?? ''), $submittedTopics) === 0) return true;
                    if ($request->practical_experiment_id) {
                        $pExp = \App\Models\PracticalExperiment::find($request->practical_experiment_id);
                        if ($pExp && !empty($pExp->experiment_no) && preg_match('/\b(?:Exp|Experiment|Ex|Expt)\.?\s*#?\s*0*' . preg_quote($pExp->experiment_no, '/') . '\b/i', $l->topics_covered ?? '')) {
                            return true;
                        }
                    }
                    return false;
                });

                // If not matched by exact topic/ID, but there is already a single log for this period slot and it's not an additional log, update that slot log
                if (!$matchingLog && !$isAdditionalLog && $existingLogs->count() === 1) {
                    $matchingLog = $existingLogs->first();
                }

                if ($matchingLog && !$isAdditionalLog) {
                    // Update the matching log
                    DB::table('class_logs_attendance')
                        ->where('id', $matchingLog->id)
                        ->update([
                            'lesson_plan_id' => $request->lesson_plan_id,
                            'topics_covered' => $submittedTopics,
                            'present_students' => json_encode($presentStudents ?? []),
                            'absent_students' => json_encode($absentStudents ?? []),
                            'recorded_by' => $recordedBy,
                            'updated_at' => now(),
                        ]);
                } else {
                    // Additional experiment on the same date or brand new slot entry -> insert new log
                    DB::table('class_logs_attendance')->insert([
                        'batch_subject_id' => $request->batch_subject_id,
                        'date' => $request->date,
                        'period' => $period,
                        'lesson_plan_id' => $request->lesson_plan_id,
                        'topics_covered' => $submittedTopics,
                        'present_students' => json_encode($presentStudents ?? []),
                        'absent_students' => json_encode($absentStudents ?? []),
                        'sub_batch' => $subBatch,
                        'recorded_by' => $recordedBy,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        // If a lesson plan was selected or topic matches, update actual_date and set status to Completed
        if ($request->lesson_plan_id) {
            $lp = LessonPlan::find($request->lesson_plan_id);
            if ($lp) {
                $lp->status = 'Completed';
                $lp->actual_date = $request->date;
                $lp->save();
            }
        } else if (!empty($submittedTopics)) {
            $lp = LessonPlan::where('batch_subject_id', $request->batch_subject_id)
                ->where(function($q) use ($submittedTopics) {
                    $q->where('topic_content', $submittedTopics)
                      ->orWhere('topic_content', 'LIKE', '%' . $submittedTopics . '%');
                })
                ->first();
            if ($lp) {
                $lp->status = 'Completed';
                $lp->actual_date = $request->date;
                $lp->save();
            }
        }

        // Also sync practical_experiments conducted_date and student_attendance if this is a practical course
        try {
            $batchSubject = \App\Models\BatchSubject::find($request->batch_subject_id);
            $matchedExp = null;

            if ($request->practical_experiment_id) {
                $pExp = \App\Models\PracticalExperiment::find($request->practical_experiment_id);
                if ($pExp) {
                    $pExp->conducted_date = $request->date;
                    $pExp->save();
                    $matchedExp = $pExp;
                }
            }

            if ($request->practical_experiment_ids && is_array($request->practical_experiment_ids)) {
                foreach ($request->practical_experiment_ids as $pId) {
                    $pExp = \App\Models\PracticalExperiment::find($pId);
                    if ($pExp) {
                        $pExp->conducted_date = $request->date;
                        $pExp->save();
                    }
                }
            }

            $practicalExps = \App\Models\PracticalExperiment::where('batch_subject_id', $request->batch_subject_id)->get();
            foreach ($practicalExps as $pExp) {
                $matched = false;
                if (!empty($pExp->title) && stripos($submittedTopics, trim($pExp->title)) !== false) {
                    $matched = true;
                } elseif (!empty($submittedTopics) && stripos(trim($pExp->title), $submittedTopics) !== false) {
                    $matched = true;
                } elseif (preg_match('/\b(?:Exp|Experiment|Ex|Expt)\.?\s*#?\s*0*' . preg_quote($pExp->experiment_no, '/') . '\b/i', $submittedTopics)) {
                    $matched = true;
                }

                if ($matched) {
                    $pExp->conducted_date = $request->date;
                    $pExp->save();
                    if (!$matchedExp) {
                        $matchedExp = $pExp;
                    }
                }
            }

            // Sync student_attendance table for all present and absent students
            if (\Schema::hasTable('student_attendance') && $batchSubject) {
                if (!empty($presentStudents)) {
                    foreach ($presentStudents as $rNo) {
                        \DB::table('student_attendance')->updateOrInsert(
                            [
                                'reg_no' => $rNo,
                                'subject_code' => $batchSubject->subject_code,
                                'date' => $request->date,
                            ],
                            [
                                'status' => 'Present',
                                'sub_batch' => $subBatch,
                                'lesson_plan_id' => $request->lesson_plan_id,
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
                if (!empty($absentStudents)) {
                    foreach ($absentStudents as $rNo) {
                        \DB::table('student_attendance')->updateOrInsert(
                            [
                                'reg_no' => $rNo,
                                'subject_code' => $batchSubject->subject_code,
                                'date' => $request->date,
                            ],
                            [
                                'status' => 'Absent',
                                'sub_batch' => $subBatch,
                                'lesson_plan_id' => $request->lesson_plan_id,
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
            }

            // If matched practical experiment, also sync practical_experiment_marks evaluation_date for present students
            if ($matchedExp && !empty($presentStudents)) {
                \App\Models\PracticalExperimentMark::where('practical_experiment_id', $matchedExp->id)
                    ->whereIn('reg_no', $presentStudents)
                    ->whereNull('evaluation_date')
                    ->update([
                        'evaluation_date' => $request->date,
                        'updated_at' => now(),
                    ]);
            }

            // Sync practical experiments conducted_date with current class logs and marks
            self::syncPracticalExperimentsWithLogs($request->batch_subject_id);
        } catch (\Exception $ex) {
            \Log::warning("PracticalExperiment / student_attendance sync notice: " . $ex->getMessage());
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Class log and attendance recorded successfully!'
        ]);
    }

    /**
     * Get tutor class students list to assign roll numbers.
     */
    public function getTutorStudents(?Request $request = null)
    {
        $staffMobile = Session::get('userId');
        $role = Session::get('userRole');

        if (!$staffMobile || !$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $staff = \App\Models\StaffProfile::where('mobile_no', $staffMobile)
            ->orWhere('email', $staffMobile)
            ->orWhere('id', $staffMobile)
            ->first();
        if ($staff && $staff->mobile_no) {
            $staffMobile = $staff->mobile_no;
        }

        $cleanMobile = preg_replace('/[^0-9]/', '', $staffMobile);

        $classes1 = DB::table('class_management')->where(function($q) use ($staffMobile, $cleanMobile) {
            $q->where('tutor_mobile_no', $staffMobile)
              ->orWhere('mentor_mobile_no', $staffMobile);
            if ($cleanMobile) {
                $q->orWhere('tutor_mobile_no', $cleanMobile)
                  ->orWhere('mentor_mobile_no', $cleanMobile);
            }
        })->get();

        $classes2 = DB::table('r26_class_management')->where(function($q) use ($staffMobile, $cleanMobile) {
            $q->where('tutor_mobile_no', $staffMobile)
              ->orWhere('mentor_mobile_no', $staffMobile);
            if ($cleanMobile) {
                $q->orWhere('tutor_mobile_no', $cleanMobile)
                  ->orWhere('mentor_mobile_no', $cleanMobile);
            }
        })->get();

        $allClasses = $classes1->concat($classes2);

        if ($allClasses->isEmpty()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'No classroom assigned as advisor/tutor/mentor to your profile.'
            ]);
        }

        $requestedClassId = request('classroom_id') ?? request('classroom');
        $classroom = null;
        if ($requestedClassId) {
            $classroom = $allClasses->firstWhere('classroom_id', $requestedClassId);
        }
        if (!$classroom) {
            $classroom = $allClasses->first();
        }

        $students = Student::getClassroomStudentsQuery($classroom->classroom_id)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'roll_no', 'sbte_reg_no', 'admission_type']);

        return response()->json([
            'status'       => 'SUCCESS',
            'classroom_id' => $classroom->classroom_id,
            'students'     => $students
        ]);
    }

    /**
     * Consolidated Semester Attendance Report for Tutor Dashboard (SBTE Kerala Clause 10)
     * Categorizes students into:
     *   - Eligible (>= 75%)
     *   - Condonation Shortage (65% - 74.9%)
     *   - Detained / Must Repeat (< 65%)
     */
    public function getConsolidatedTutorAttendance(Request $request)
    {
        $staffMobile = Session::get('userId');
        $role = Session::get('userRole');

        if (!$staffMobile || !in_array($role, ['Tutor', 'HOD', 'Lecturer', 'Demonstrator', 'Workshop Superintendent', 'Principal', 'Admin', 'Super_Admin', 'Workshop_Instructor', 'Workshop Instructor', 'Tradesman', 'Trade_Instructor'])) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $staff = \App\Models\StaffProfile::where('mobile_no', $staffMobile)
            ->orWhere('email', $staffMobile)
            ->orWhere('id', $staffMobile)
            ->first();
        if ($staff && $staff->mobile_no) {
            $staffMobile = $staff->mobile_no;
        }

        $cleanMobile = preg_replace('/[^0-9]/', '', $staffMobile);

        $classes1 = DB::table('class_management')->where(function($q) use ($staffMobile, $cleanMobile) {
            $q->where('tutor_mobile_no', $staffMobile)->orWhere('mentor_mobile_no', $staffMobile);
            if ($cleanMobile) {
                $q->orWhere('tutor_mobile_no', $cleanMobile)->orWhere('mentor_mobile_no', $cleanMobile);
            }
        })->get();

        $classes2 = DB::table('r26_class_management')->where(function($q) use ($staffMobile, $cleanMobile) {
            $q->where('tutor_mobile_no', $staffMobile)->orWhere('mentor_mobile_no', $staffMobile);
            if ($cleanMobile) {
                $q->orWhere('tutor_mobile_no', $cleanMobile)->orWhere('mentor_mobile_no', $cleanMobile);
            }
        })->get();

        $allClasses = $classes1->concat($classes2);

        $requestedClassId = $request->input('classroom_id') ?? $request->input('classroom');
        $classroom = null;
        if ($requestedClassId) {
            $classroom = DB::table('class_management')->where('classroom_id', $requestedClassId)->first();
            if (!$classroom) {
                $classroom = DB::table('r26_class_management')->where('classroom_id', $requestedClassId)->first();
            }
        }
        if (!$classroom) {
            $classroom = $allClasses->first();
        }

        // If still not resolved and user is admin/principal/HOD, fallback to active department classroom
        if (!$classroom) {
            $userBranch = Session::get('userBranch');
            if ($userBranch) {
                $classroom = DB::table('class_management')->where('branch', $userBranch)->first();
                if (!$classroom && Schema::hasTable('r26_class_management')) {
                    $classroom = DB::table('r26_class_management')->where('branch', $userBranch)->first();
                }
            }
            if (!$classroom) {
                $classroom = DB::table('class_management')->first();
                if (!$classroom && Schema::hasTable('r26_class_management')) {
                    $classroom = DB::table('r26_class_management')->first();
                }
            }
        }

        if (!$classroom) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'No classroom assigned as advisor/tutor/mentor to your profile.'
            ]);
        }

        $classroomId = $classroom->classroom_id;

        $subjectsQuery = BatchSubject::where('classroom_id', $classroomId);
        if (!empty($classroom->current_semester)) {
            $subjectsQuery->where('semester', (int)$classroom->current_semester);
        }
        $subjects = $subjectsQuery->orderBy('subject_code', 'asc')
            ->get(['id', 'subject_code', 'subject_name', 'subject_type']);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $targetStudent = $request->input('student') ?? $request->input('reg_no');

        $studentsQuery = Student::getClassroomStudentsQuery($classroomId)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC');

        $students = $studentsQuery->get(['reg_no', 'name', 'roll_no', 'sbte_reg_no', 'phone', 'guardian_mobile']);

        if ($targetStudent) {
            $students = $students->filter(fn($s) => $s->reg_no == $targetStudent || $s->sbte_reg_no == $targetStudent)->values();
        }

        $subjectCodes = $subjects->pluck('subject_code')->filter()->unique();
        $subjectIds = $subjects->pluck('id');

        $studentAttQuery = DB::table('student_attendance')
            ->whereIn('subject_code', $subjectCodes);
        if ($fromDate) {
            $studentAttQuery->where('date', '>=', $fromDate);
        }
        if ($toDate) {
            $studentAttQuery->where('date', '<=', $toDate);
        }
        $studentAttQuery = $studentAttQuery->get();
        $studentAttGrouped = $studentAttQuery->groupBy('reg_no');

        $classLogsQuery = DB::table('class_logs_attendance')
            ->whereIn('batch_subject_id', $subjectIds);
        if ($fromDate) {
            $classLogsQuery->where('date', '>=', $fromDate);
        }
        if ($toDate) {
            $classLogsQuery->where('date', '<=', $toDate);
        }
        $classLogs = $classLogsQuery->get();
        $classLogsBySubject = $classLogs->groupBy('batch_subject_id');

        $assignedLabBatches = DB::table('r26_student_lab_batches')
            ->whereIn('batch_subject_id', $subjectIds)
            ->get()
            ->groupBy('batch_subject_id');

        $tutorClassRecords = collect();
        if (Schema::hasTable('tutor_class_attendances')) {
            $tutorClassRecords = DB::table('tutor_class_attendances')
                ->where('classroom_id', $classroomId)
                ->get()
                ->keyBy('reg_no');
        }

        $reportRows = [];
        $totalEligible = 0;
        $totalCondonation = 0;
        $totalDetained = 0;
        $aggregateSum = 0;

        foreach ($students as $stud) {
            $regNo = $stud->reg_no;
            $stRecords = $studentAttGrouped->get($regNo, collect());

            $subjectBreakdown = [];
            $totalConductedAll = 0;
            $totalAttendedAll = 0;

            foreach ($subjects as $subj) {
                $sCode = $subj->subject_code;
                $sLogs = $classLogsBySubject->get($subj->id, collect());
                $stSubjAtt = $stRecords->where('subject_code', $sCode);

                $isPractical = stripos($subj->subject_type ?? '', 'pract') !== false || stripos($subj->subject_type ?? '', 'lab') !== false;
                $isSeminar = stripos($subj->subject_type ?? '', 'seminar') !== false;
                $isProject = stripos($subj->subject_type ?? '', 'project') !== false;

                // Resolve student's lab batch (1 or 2)
                $labBatch = null;
                $sBatches = $assignedLabBatches->get($subj->id, collect())->keyBy('reg_no');
                if ($sBatches->has($regNo)) {
                    $labBatch = (string)$sBatches->get($regNo)->lab_batch;
                } elseif (!empty($subj->lab_batch_cutoff) && $stud->roll_no !== null) {
                    $labBatch = ((int)$stud->roll_no <= (int)$subj->lab_batch_cutoff) ? '1' : '2';
                } else {
                    $labBatch = '1';
                }

                $conducted = 0;
                $attended = 0;

                if ($sLogs->isNotEmpty()) {
                    $slots1 = [];
                    $slots2 = [];
                    $slotsWhole = [];
                    $studentSlots = [];

                    foreach ($sLogs as $log) {
                        $slotKey = $log->date . '_P' . $log->period;
                        $sb = (string)($log->sub_batch ?? 'Whole');
                        if ($sb === '1' || $sb === 1) {
                            $slots1[$slotKey] = true;
                        } elseif ($sb === '2' || $sb === 2) {
                            $slots2[$slotKey] = true;
                        } else {
                            $slotsWhole[$slotKey] = true;
                        }

                        $pArr = json_decode($log->present_students ?? '[]', true) ?: [];
                        if (in_array($regNo, $pArr)) {
                            $studentSlots[$slotKey] = true;
                        }
                    }

                    if ($isPractical) {
                        $b1Count = count($slots1) + count($slotsWhole);
                        $b2Count = count($slots2) + count($slotsWhole);
                        $conducted = ($labBatch === '2') ? ($b2Count ?: $sLogs->count()) : ($b1Count ?: $sLogs->count());
                    } else {
                        $conducted = (count($slots1) + count($slots2) + count($slotsWhole)) ?: $sLogs->count();
                    }
                    $attended = min($conducted, count($studentSlots));
                } elseif ($stSubjAtt->isNotEmpty()) {
                    $conducted = $stSubjAtt->count();
                    $attended = $stSubjAtt->whereIn('status', ['Present', 'Late'])->count();
                }

                // Authoritative attendance percentage:
                // Teams uploaded attendance in student_attendance is purely official for attendance percentage & CIA
                if ($stSubjAtt->isNotEmpty()) {
                    if ($isPractical && !empty($labBatch)) {
                        $stSubjAttFiltered = $stSubjAtt->filter(function($att) use ($labBatch) {
                            $sb = (string)($att->sub_batch ?? 'Whole');
                            if ($sb === $labBatch || $sb === 'Whole') return true;
                            return in_array($att->status, ['Present', 'Late']);
                        });
                        if ($stSubjAttFiltered->isNotEmpty()) {
                            $stSubjAtt = $stSubjAttFiltered;
                        }
                    }
                    $offTot = $stSubjAtt->count();
                    $offPres = $stSubjAtt->whereIn('status', ['Present', 'Late'])->count();
                    $pct = ($offTot > 0) ? round(($offPres / $offTot) * 100, 1) : 100.0;
                    if ($conducted == 0) {
                        $conducted = $offTot;
                        $attended = $offPres;
                    }
                } else {
                    $pct = $conducted > 0 ? round(($attended / $conducted) * 100, 1) : 100.0;
                }

                $maxAttMark = 10.0;
                if ($isPractical || $isProject) {
                    $maxAttMark = 15.0;
                } elseif ($isSeminar) {
                    $maxAttMark = 7.5;
                }

                $ciaAttMark = \App\Services\AttainmentService::calculateR21AttendanceMark($pct, $maxAttMark);

                $subjectBreakdown[$subj->id] = [
                    'subject_id' => $subj->id,
                    'subject_code' => $sCode,
                    'subject_name' => $subj->subject_name,
                    'subject_type' => $subj->subject_type ?? 'Theory',
                    'conducted' => $conducted,
                    'attended' => $attended,
                    'percentage' => $pct,
                    'cia_attendance_mark' => $ciaAttMark
                ];

                $totalConductedAll += $conducted;
                $totalAttendedAll += $attended;
            }

            // If tutor uploaded authoritative TEAMS Class Attendance PDF, use that for overall attendance & eligibility
            $tutorOfficial = $tutorClassRecords->get($regNo) ?: ($stud->sbte_reg_no ? $tutorClassRecords->get($stud->sbte_reg_no) : null);
            if ($tutorOfficial) {
                $totalConductedAll = ((int)$tutorOfficial->total_hours > 0) ? (int)$tutorOfficial->total_hours : $totalConductedAll;
                $totalAttendedAll = ((int)$tutorOfficial->total_hours > 0) ? (int)$tutorOfficial->attended_hours : $totalAttendedAll;
                $overallPct = (float)$tutorOfficial->final_percentage;
                $status = $tutorOfficial->eligibility_status ?: ($overallPct >= 75.0 ? 'Eligible' : ($overallPct >= 65.0 ? 'Condonation' : 'Detained'));
            } else {
                $overallPct = $totalConductedAll > 0 ? round(($totalAttendedAll / $totalConductedAll) * 100, 1) : 100.0;
                if ($overallPct >= 75.0) {
                    $status = 'Eligible';
                } elseif ($overallPct >= 65.0) {
                    $status = 'Condonation';
                } else {
                    $status = 'Detained';
                }
            }

            if ($status === 'Eligible') {
                $statusBadge = 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
                $totalEligible++;
            } elseif ($status === 'Condonation' || $status === 'Special Condonation') {
                $statusBadge = 'bg-amber-500/20 text-amber-400 border border-amber-500/30';
                $totalCondonation++;
            } else {
                $statusBadge = 'bg-rose-500/20 text-rose-400 border border-rose-500/30';
                $totalDetained++;
            }

            $aggregateSum += $overallPct;

            $reportRows[] = [
                'roll_no' => $stud->roll_no,
                'reg_no' => $regNo,
                'sbte_reg_no' => $stud->sbte_reg_no ?: $regNo,
                'name' => $stud->name,
                'phone' => $stud->guardian_mobile ?: $stud->phone,
                'total_conducted' => $totalConductedAll,
                'total_attended' => $totalAttendedAll,
                'overall_percentage' => $overallPct,
                'status' => $status,
                'status_badge' => $statusBadge,
                'subjects' => $subjectBreakdown
            ];
        }

        $totalStudents = count($students);
        $avgAttendance = $totalStudents > 0 ? round($aggregateSum / $totalStudents, 1) : 0.0;

        $periodLabel = 'Full Semester';
        if ($fromDate && $toDate) {
            $periodLabel = date('d-m-Y', strtotime($fromDate)) . ' to ' . date('d-m-Y', strtotime($toDate));
        } elseif ($fromDate) {
            $periodLabel = 'From ' . date('d-m-Y', strtotime($fromDate));
        } elseif ($toDate) {
            $periodLabel = 'Up to ' . date('d-m-Y', strtotime($toDate));
        }

        return response()->json([
            'status' => 'SUCCESS',
            'classroom' => [
                'id' => $classroom->classroom_id,
                'name' => $classroom->classroom_id,
                'department' => $classroom->department ?? $classroom->branch ?? '',
                'semester' => $classroom->current_semester ?? '',
            ],
            'period' => [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'label' => $periodLabel
            ],
            'summary' => [
                'total_students' => $totalStudents,
                'eligible_count' => $totalEligible,
                'condonation_count' => $totalCondonation,
                'detained_count' => $totalDetained,
                'average_attendance' => $avgAttendance
            ],
            'subjects' => $subjects,
            'students' => $reportRows
        ]);
    }

    /**
     * Printable Consolidated or Individual Student Semester Attendance Register
     */
    public function printTutorAttendanceReport(Request $request)
    {
        $res = $this->getConsolidatedTutorAttendance($request);
        $data = $res->getData(true);

        if (($data['status'] ?? '') !== 'SUCCESS') {
            abort(404, $data['message'] ?? 'Failed to load report.');
        }

        $classroomId = $data['classroom']['id'];
        $classroom = DB::table('class_management')->where('classroom_id', $classroomId)->first();
        if (!$classroom) {
            $classroom = DB::table('r26_class_management')->where('classroom_id', $classroomId)->first();
        }

        $mode = $request->query('mode', 'consolidated');
        $targetStudent = $request->query('student') ?? $request->query('reg_no');

        // Check if individual student report requested
        if ($targetStudent || in_array($mode, ['single', 'student', 'card'])) {
            $studentData = $data['students'][0] ?? null;
            if (!$studentData) {
                abort(404, 'Student attendance data not found for this classroom.');
            }

            return view('tutor.attendance_student_print', [
                'classroom' => $classroom,
                'period' => $data['period'] ?? ['label' => 'Full Semester'],
                'summary' => $data['summary'] ?? [],
                'subjects' => collect($data['subjects'])->map(fn($s) => (object)$s),
                'student' => $studentData
            ]);
        }

        return view('tutor.attendance_consolidated_print', [
            'classroom' => $classroom,
            'period' => $data['period'] ?? ['label' => 'Full Semester'],
            'summary' => $data['summary'],
            'subjects' => collect($data['subjects'])->map(fn($s) => (object)$s),
            'students' => $data['students']
        ]);
    }

    /**
     * Print Individual Student Attendance & Condonation Statement
     */
    public function printStudentAttendanceReport(Request $request, $regNo = null)
    {
        $regNo = $regNo ?: $request->input('reg_no') ?: $request->input('student');
        if ($regNo) {
            $regNo = urldecode(trim((string)$regNo));
        }
        $request->merge(['student' => $regNo, 'mode' => 'single']);
        return $this->printTutorAttendanceReport($request);
    }

    /**
     * Update student roll numbers in bulk.
     */
    public function updateRollNumbers(Request $request)
    {
        $role = Session::get('userRole');
        // Any authenticated staff member who is not a student may assign roll numbers
        // (tutor assignment is by class record, not solely by designation)
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'roll_numbers' => 'required|array',
            'roll_numbers.*.reg_no' => 'required|exists:students,reg_no',
            'roll_numbers.*.roll_no' => 'nullable|integer|min:1'
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->roll_numbers as $item) {
                Student::where('reg_no', $item['reg_no'])->update([
                    'roll_no' => $item['roll_no'] ?: null
                ]);
            }
        });

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Student roll numbers updated successfully!'
        ]);
    }

    /**
     * Get attendance reports (logs and matrix) for a specific subject.
     */
    public function getReports($batchSubjectId)
    {
        $role = Session::get('userRole');
        if (!$role || $role === 'Student') {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $batchSubject = BatchSubject::findOrFail($batchSubjectId);
        $isPractical = ($batchSubject->subject_type !== 'Theory') || ($batchSubject->lab_batch_mode === 'split');

        // Fetch practical experiments for this subject
        $practicalExperiments = \App\Models\PracticalExperiment::where('batch_subject_id', $batchSubjectId)
            ->orderByRaw('CAST(experiment_no AS UNSIGNED), experiment_no ASC')
            ->get(['id', 'experiment_no', 'title', 'co_tag', 'conducted_date']);

        // 1. Fetch Class Attendance Logs in chronological order with staff profile join
        $rawLogs = DB::table('class_logs_attendance')
            ->leftJoin('staff_profiles', 'class_logs_attendance.recorded_by', '=', 'staff_profiles.mobile_no')
            ->where('class_logs_attendance.batch_subject_id', $batchSubjectId)
            ->select(
                'class_logs_attendance.*',
                'staff_profiles.name as staff_name',
                'staff_profiles.mobile_no as staff_mobile'
            )
            ->orderBy('class_logs_attendance.date', 'asc')
            ->orderBy('class_logs_attendance.period', 'asc')
            ->orderBy('class_logs_attendance.id', 'asc')
            ->get();

        // Group continuous per-period logs into consolidated session entries (by date, sub_batch for practical labs)
        $groupedSessions = [];
        foreach ($rawLogs as $raw) {
            if ($isPractical) {
                $key = $raw->date . '__' . ($raw->sub_batch ?? 'Whole');
            } else {
                $key = $raw->date . '__' . ($raw->sub_batch ?? 'Whole') . '__' . trim($raw->topics_covered ?? '') . '__' . ($raw->lesson_plan_id ?? '0');
            }

            if (!isset($groupedSessions[$key])) {
                $groupedSessions[$key] = [
                    'id' => $raw->id,
                    'log_ids' => [$raw->id],
                    'date' => $raw->date,
                    'period' => (string)$raw->period,
                    'periods' => [(int)$raw->period],
                    'sub_batch' => $raw->sub_batch ?? 'Whole',
                    'lesson_plan_id' => $raw->lesson_plan_id,
                    'topics_covered' => $raw->topics_covered,
                    'topics_list' => array_filter([trim($raw->topics_covered ?? '')]),
                    'present_students' => $raw->present_students,
                    'absent_students' => $raw->absent_students,
                    'present_count' => count(json_decode($raw->present_students ?? '[]', true) ?: []),
                    'absent_count' => count(json_decode($raw->absent_students ?? '[]', true) ?: []),
                    'recorded_by' => $raw->recorded_by,
                    'staff_name' => $raw->staff_name ?: ($raw->recorded_by ?: 'Faculty'),
                    'created_at' => $raw->created_at,
                    'updated_at' => $raw->updated_at,
                ];
            } else {
                $groupedSessions[$key]['log_ids'][] = $raw->id;
                if (!in_array((int)$raw->period, $groupedSessions[$key]['periods'])) {
                    $groupedSessions[$key]['periods'][] = (int)$raw->period;
                    sort($groupedSessions[$key]['periods']);
                }
                $t = trim($raw->topics_covered ?? '');
                if ($t && !in_array($t, $groupedSessions[$key]['topics_list'])) {
                    $groupedSessions[$key]['topics_list'][] = $t;
                    $groupedSessions[$key]['topics_covered'] = implode(' / ', array_filter($groupedSessions[$key]['topics_list']));
                }
                $pCount = count(json_decode($raw->present_students ?? '[]', true) ?: []);
                if ($pCount > 0 && $groupedSessions[$key]['present_count'] === 0) {
                    $groupedSessions[$key]['present_students'] = $raw->present_students;
                    $groupedSessions[$key]['absent_students'] = $raw->absent_students;
                    $groupedSessions[$key]['present_count'] = $pCount;
                    $groupedSessions[$key]['absent_count'] = count(json_decode($raw->absent_students ?? '[]', true) ?: []);
                }
            }
        }

        // Convert to indexed list and compute permanent serial numbers ascending
        $sessionList = array_values($groupedSessions);
        usort($sessionList, function($a, $b) {
            $cmp = strcmp($a['date'], $b['date']);
            if ($cmp !== 0) return $cmp;
            return ($a['periods'][0] ?? 0) <=> ($b['periods'][0] ?? 0);
        });

        $sl = 1;
        foreach ($sessionList as &$s) {
            $s['sl_no'] = $sl++;
            $s['period'] = implode(', ', $s['periods']);
            $s['period_display'] = count($s['periods']) > 1 ? ('Periods ' . implode(', ', $s['periods'])) : ('Period ' . ($s['periods'][0] ?? 1));
        }
        unset($s);

        // Sort descending (latest date and latest logs on top) for UI presentation
        usort($sessionList, function($a, $b) {
            $cmp = strcmp($b['date'], $a['date']);
            if ($cmp !== 0) return $cmp;
            return ($b['periods'][0] ?? 0) <=> ($a['periods'][0] ?? 0);
        });

        $logs = $sessionList;

        // 2. Fetch Date-Wise Attendance Matrix
        $batchSubject = BatchSubject::findOrFail($batchSubjectId);
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->where(function($q) {
                $q->where('status', 'Approved')->orWhere('status', 'Active');
            })
            ->where(function($q) {
                $q->whereNull('academic_status')->orWhere('academic_status', 'Active');
            })
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'roll_no']);

        // Gather unique date/periods
        $dates = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubjectId)
            ->orderBy('date', 'asc')
            ->orderBy('period', 'asc')
            ->get(['date', 'period']);

        $matrix = [];
        foreach ($students as $s) {
            $attendanceData = [];
            foreach ($dates as $d) {
                // Find log record for this date and period
                $log = DB::table('class_logs_attendance')
                    ->where('batch_subject_id', $batchSubjectId)
                    ->where('date', $d->date)
                    ->where('period', $d->period)
                    ->first();
                
                $status = '-'; // Not marked
                if ($log) {
                    $presentList = json_decode($log->present_students ?? '[]', true);
                    $absentList = json_decode($log->absent_students ?? '[]', true);
                    if (in_array($s->reg_no, $presentList)) {
                        $status = 'P';
                    } elseif (in_array($s->reg_no, $absentList)) {
                        $status = 'A';
                    }
                }
                $key = $d->date . ' | P' . $d->period;
                $attendanceData[$key] = $status;
            }
            $matrix[] = [
                'roll_no' => $s->roll_no,
                'name' => $s->name,
                'reg_no' => $s->reg_no,
                'attendance' => $attendanceData
            ];
        }

        return response()->json([
            'status' => 'SUCCESS',
            'logs' => $logs,
            'total_hours' => $rawLogs->count(),
            'total_sessions' => count($sessionList),
            'dates' => $dates,
            'matrix' => $matrix,
            'experiments' => $practicalExperiments
        ]);
    }

    /**
     * Delete an accidental or duplicate class log entry and clean up connected records safely.
     */
    public function deleteAttendanceLog(Request $request)
    {
        $role = Session::get('userRole');
        $recordedBy = Session::get('userId');
        if (!$role || $role === 'Student' || !$recordedBy) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'batch_subject_id' => 'required|exists:batch_subjects,id',
            'log_ids' => 'nullable',
            'log_id' => 'nullable|integer',
        ]);

        $batchSubjectId = $request->batch_subject_id;
        $explicitLogIds = $request->input('log_ids');
        if (!empty($explicitLogIds) && !is_array($explicitLogIds)) {
            $explicitLogIds = array_map('intval', explode(',', (string)$explicitLogIds));
        } elseif (!empty($explicitLogIds) && is_array($explicitLogIds)) {
            $explicitLogIds = array_map('intval', $explicitLogIds);
        } else {
            $explicitLogIds = [];
        }
        if ($request->log_id && empty($explicitLogIds)) {
            $explicitLogIds = [(int)$request->log_id];
        }

        if (empty($explicitLogIds)) {
            return response()->json(['status' => 'ERROR', 'message' => 'No log ID specified for deletion.'], 422);
        }

        $batchSubject = \App\Models\BatchSubject::find($batchSubjectId);
        if (!$batchSubject) {
            return response()->json(['status' => 'ERROR', 'message' => 'Batch subject not found.'], 404);
        }

        $logsToDelete = DB::table('class_logs_attendance')
            ->where('batch_subject_id', $batchSubjectId)
            ->whereIn('id', $explicitLogIds)
            ->get();

        if ($logsToDelete->isEmpty()) {
            return response()->json(['status' => 'ERROR', 'message' => 'Log entry not found or already deleted.'], 404);
        }

        $firstLog = $logsToDelete->first();
        $date = $firstLog->date;
        $subBatch = $firstLog->sub_batch ?? 'Whole';
        $lessonPlanId = $firstLog->lesson_plan_id;
        $topicsCovered = $firstLog->topics_covered;

        DB::transaction(function () use ($logsToDelete, $batchSubjectId, $batchSubject, $date, $subBatch, $lessonPlanId, $topicsCovered) {
            $deleteIds = $logsToDelete->pluck('id')->toArray();

            // 1. Delete the specified class_logs_attendance rows
            DB::table('class_logs_attendance')
                ->whereIn('id', $deleteIds)
                ->delete();

            // 2. Duplicate check: verify if remaining logs exist for this subject on this date & sub_batch
            $remainingLogs = DB::table('class_logs_attendance')
                ->where('batch_subject_id', $batchSubjectId)
                ->where('date', $date)
                ->where('sub_batch', $subBatch)
                ->get();

            if ($remainingLogs->isEmpty()) {
                // If NO other logs exist on this date for this batch, safely clean up student_attendance
                if (\Schema::hasTable('student_attendance')) {
                    DB::table('student_attendance')
                        ->where('subject_code', $batchSubject->subject_code)
                        ->where('date', $date)
                        ->where(function ($q) use ($subBatch) {
                            if ($subBatch && $subBatch !== 'Whole') {
                                $q->where('sub_batch', $subBatch);
                            }
                        })
                        ->delete();
                }
            } else {
                // Legitimate surviving duplicate exists!
                // Keep student_attendance intact so valid attendance records are fully preserved.
            }

            // 3. Revert Lesson Plan status if this was the sole log for it
            if ($lessonPlanId) {
                $otherLpLogs = DB::table('class_logs_attendance')
                    ->where('batch_subject_id', $batchSubjectId)
                    ->where('lesson_plan_id', $lessonPlanId)
                    ->exists();

                if (!$otherLpLogs) {
                    $lp = \App\Models\LessonPlan::find($lessonPlanId);
                    if ($lp && $lp->actual_date === $date) {
                        $lp->actual_date = null;
                        $lp->status = 'Pending';
                        $lp->save();
                    }
                }
            }

            // 4. Revert Practical Experiment conducted_date if no other logs reference it
            try {
                $practicalExps = \App\Models\PracticalExperiment::where('batch_subject_id', $batchSubjectId)
                    ->where('conducted_date', $date)
                    ->get();

                foreach ($practicalExps as $pExp) {
                    // Check if other logs for this subject still reference this experiment
                    $anyRemainingExpLog = DB::table('class_logs_attendance')
                        ->where('batch_subject_id', $batchSubjectId)
                        ->get()
                        ->filter(function ($l) use ($pExp) {
                            $t = strtolower($l->topics_covered ?? '');
                            return (stripos($t, strtolower($pExp->title ?? '')) !== false)
                                || preg_match('/\b(?:exp|experiment|ex)\.?\s*#?\s*0*' . preg_quote($pExp->experiment_no, '/') . '\b/i', $t);
                        });

                    if ($anyRemainingExpLog->isEmpty()) {
                        $pExp->conducted_date = null;
                        $pExp->save();
                    }
                }
            } catch (\Exception $e) {
                \Log::warning("Revert practical experiment notice on log delete: " . $e->getMessage());
            }

            // Sync practical experiments conducted_date with remaining class logs and marks
            self::syncPracticalExperimentsWithLogs($batchSubjectId);
        });

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Log entry and connected records removed successfully.'
        ]);
    }

    /**
     * Synchronize practical_experiments conducted_date with class_logs_attendance and practical_experiment_marks.
     * Ensures experiments conducted in class logs or graded with real marks have correct conducted_date,
     * and clears conducted_date from experiments that were never conducted or have only 0-mark placeholders.
     */
    public static function syncPracticalExperimentsWithLogs($batchSubjectId)
    {
        try {
            if (!$batchSubjectId) return;

            $experiments = \App\Models\PracticalExperiment::where('batch_subject_id', $batchSubjectId)->get();
            if ($experiments->isEmpty()) {
                return;
            }

            $classLogs = DB::table('class_logs_attendance')
                ->where('batch_subject_id', $batchSubjectId)
                ->orderBy('date', 'asc')
                ->get(['id', 'date', 'period', 'topics_covered', 'lesson_plan_id']);

            $expIds = $experiments->pluck('id')->toArray();
            $marksWithScores = DB::table('practical_experiment_marks')
                ->whereIn('practical_experiment_id', $expIds)
                ->where('total_mark', '>', 0)
                ->get(['practical_experiment_id', 'evaluation_date', 'total_mark']);

            foreach ($experiments as $exp) {
                $expNo = trim((string)$exp->experiment_no);
                $expTitle = strtolower(trim((string)($exp->title ?? '')));
                $matchedLogDate = null;

                // 1. Check if class_logs_attendance covers this experiment
                if ($classLogs->isNotEmpty()) {
                    foreach ($classLogs as $l) {
                        $t = trim((string)($l->topics_covered ?? ''));
                        if (empty($t)) continue;

                        $matched = false;

                        // Match "Exp 10", "Experiment 10", "Expt 10", "Ex. 10"
                        if (preg_match('/\b(?:exp|experiment|ex|expt)\.?\s*#?\s*0*' . preg_quote($expNo, '/') . '\b/i', $t)) {
                            $matched = true;
                        }
                        // Match comma/ampersand separated lists e.g. "Exp 10, 11", "Expts 10 & 11"
                        elseif (preg_match('/\b(?:exp|experiment|ex|expt|experiments|expts)s?\.?\s*#?([0-9\s,&-]+)/i', $t, $mList)) {
                            $nums = preg_split('/[\s,&-]+/', $mList[1]);
                            if (in_array($expNo, array_map('trim', $nums))) {
                                $matched = true;
                            }
                        }
                        // Match title substring (at least 6 chars to avoid trivial matches)
                        elseif (!empty($expTitle) && strlen($expTitle) >= 6) {
                            $tLower = strtolower($t);
                            if (str_contains($tLower, $expTitle) || (strlen($tLower) >= 6 && str_contains($expTitle, $tLower))) {
                                $matched = true;
                            }
                        }

                        if ($matched) {
                            $matchedLogDate = $l->date;
                            break; // Most recent date because classLogs is ordered desc
                        }
                    }
                }

                if ($matchedLogDate) {
                    // Update conducted_date to the log date if different
                    if ($exp->conducted_date !== $matchedLogDate) {
                        DB::table('practical_experiments')->where('id', $exp->id)->update([
                            'conducted_date' => $matchedLogDate,
                            'updated_at' => now(),
                        ]);
                    }
                } else {
                    // 2. Check if student marks with score > 0 exist for this experiment
                    $expMarks = $marksWithScores->where('practical_experiment_id', $exp->id);
                    if ($expMarks->isNotEmpty()) {
                        $firstDateMark = $expMarks->first(fn($m) => !empty($m->evaluation_date));
                        $evalDate = $firstDateMark ? $firstDateMark->evaluation_date : ($exp->conducted_date ?: date('Y-m-d'));
                        if ($exp->conducted_date !== $evalDate) {
                            DB::table('practical_experiments')->where('id', $exp->id)->update([
                                'conducted_date' => $evalDate,
                                'updated_at' => now(),
                            ]);
                        }
                    } else {
                        // 3. Neither class log nor positive marks exist -> MUST be unconducted (null)
                        if ($exp->conducted_date !== null) {
                            DB::table('practical_experiments')->where('id', $exp->id)->update([
                                'conducted_date' => null,
                                'updated_at' => now(),
                            ]);
                        }
                        // Clean up any orphaned placeholder rows with no actual score > 0
                        DB::table('practical_experiment_marks')
                            ->where('practical_experiment_id', $exp->id)
                            ->where('total_mark', '<=', 0)
                            ->where('rough_record', '<=', 0)
                            ->where('fair_record', '<=', 0)
                            ->where('prerequisites', '<=', 0)
                            ->where('work_done', '<=', 0)
                            ->where('result', '<=', 0)
                            ->delete();
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning("syncPracticalExperimentsWithLogs error: " . $e->getMessage());
        }
    }
}
