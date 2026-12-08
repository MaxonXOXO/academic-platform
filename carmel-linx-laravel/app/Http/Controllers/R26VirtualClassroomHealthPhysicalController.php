<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\BatchSubject;
use App\Models\ClassManagement;
use App\Models\R26ClassManagement;
use App\Models\Student;
use App\Models\LessonPlan;
use App\Models\R26HealthPhysicalCourseFile;
use App\Models\R26HealthPhysicalEvaluation;
use App\Models\R26HealthPhysicalFitnessTest;
use App\Models\R26HealthPhysicalEseMark;
use App\Models\R26OpenEndedEvaluation;
use App\Models\StaffProfile;
use App\Models\StudentProfile;

class R26VirtualClassroomHealthPhysicalController extends Controller
{
    /**
     * Virtual Classroom for Health and Physical Education (R2026 S1 Unique Paper)
     */
    public function show($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::find($subjectId);
        if (!$batchSubject) {
            abort(404, 'Subject not found.');
        }

        // Fetch classroom
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        if (!$classroom) {
            $classroom = R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        }
        if (!$classroom) {
            abort(404, 'Classroom not found.');
        }

        // Enrolled Students Query
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no', 'academic_status']);

        // Fetch or Create Health & Physical Course File Record
        $hpCourseFile = R26HealthPhysicalCourseFile::where('batch_subject_id', $subjectId)->first();

        if ($hpCourseFile && !empty($batchSubject->subject_code) && $hpCourseFile->course_code !== $batchSubject->subject_code) {
            $hpCourseFile->update(['course_code' => $batchSubject->subject_code]);
            $hpCourseFile->course_code = $batchSubject->subject_code;
        }

        if (!$hpCourseFile) {
            $hpCourseFile = R26HealthPhysicalCourseFile::create([
                'batch_subject_id' => $subjectId,
                'program' => $classroom->department ?? 'Engineering',
                'course_title' => $batchSubject->subject_name ?: 'Health and Physical Education',
                'course_code' => $batchSubject->subject_code ?: '1009',
                'semester' => 'I',
                'type_of_course' => 'Health & Physical',
                'teaching_scheme' => '0:0:2:0',
                'contact_hours' => 30,
                'credits' => 1.0,
                'cie_marks' => 60,
                'ese_marks' => 40,
                'parsed_cos' => [
                    ['id' => 'CO1', 'description' => 'Demonstrate understanding of personal health, hygiene, and physical fitness principles.', 'cognitive_level' => 'Understand'],
                    ['id' => 'CO2', 'description' => 'Perform posture evaluation, warming-up exercises, and basic physical fitness assessments.', 'cognitive_level' => 'Apply'],
                    ['id' => 'CO3', 'description' => 'Demonstrate skills, techniques, and sportsmanship in chosen games/athletics.', 'cognitive_level' => 'Apply'],
                    ['id' => 'CO4', 'description' => 'Practice yoga, stress management, first aid, and lifestyle disease prevention.', 'cognitive_level' => 'Apply']
                ],
                'parsed_activities' => [
                    ['activity_no' => 'ACT-01', 'title' => 'Orientation, Body Mass Index (BMI) & Posture Assessment', 'co_id' => 'CO1', 'hours' => 3],
                    ['activity_no' => 'ACT-02', 'title' => 'Warming-Up Protocols & General Physical Fitness Drills', 'co_id' => 'CO2', 'hours' => 3],
                    ['activity_no' => 'ACT-03', 'title' => 'Calisthenics, Aerobics & Cardiovascular Endurance Activities', 'co_id' => 'CO2', 'hours' => 3],
                    ['activity_no' => 'ACT-04', 'title' => 'Athletic Events - Sprint, Distance Running & Relay Technique', 'co_id' => 'CO3', 'hours' => 3],
                    ['activity_no' => 'ACT-05', 'title' => 'Major Games Skill Practice (Volleyball / Football / Basketball / Badminton)', 'co_id' => 'CO3', 'hours' => 6],
                    ['activity_no' => 'ACT-06', 'title' => 'Yogic Asanas, Pranayama & Relaxation Techniques for Stress Relief', 'co_id' => 'CO4', 'hours' => 4],
                    ['activity_no' => 'ACT-07', 'title' => 'First Aid, CPR Fundamentals & Sports Injury Management', 'co_id' => 'CO4', 'hours' => 4],
                    ['activity_no' => 'ACT-08', 'title' => 'Fitness Test Evaluation, Logbook Submission & Physical Viva', 'co_id' => 'CO4', 'hours' => 4]
                ],
                'parsed_copo' => [
                    'credit' => 1.0,
                    'l_t_p_r' => '0:0:2:0',
                    'cie_marks' => 60,
                    'ese_marks' => 40,
                    'total_hours' => 30,
                    'mappings' => [
                        'CO1' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                        'CO2' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                        'CO3' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                        'CO4' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2']
                    ]
                ],
                'parsed_eval_scheme' => [
                    'day_work' => [
                        ['key' => 'c1', 'title' => 'Physical Fitness & Warm-Up', 'max_marks' => 10],
                        ['key' => 'c2', 'title' => 'Skill Execution & Technique', 'max_marks' => 15],
                        ['key' => 'c3', 'title' => 'Activity Logbook / Record', 'max_marks' => 10],
                        ['key' => 'c4', 'title' => 'Viva-Voce & Game Rules', 'max_marks' => 10],
                        ['key' => 'c5', 'title' => 'Sportsmanship & Attendance', 'max_marks' => 5]
                    ],
                    'total_max' => 50
                ]
            ]);
        }

        // Dynamic Evaluation Scheme extracted from uploaded PDF
        $evalScheme = $hpCourseFile->parsed_eval_scheme ?: [
            'day_work' => [
                ['key' => 'c1', 'title' => 'Physical Fitness & Warm-Up', 'max_marks' => 10],
                ['key' => 'c2', 'title' => 'Skill Execution & Technique', 'max_marks' => 15],
                ['key' => 'c3', 'title' => 'Activity Logbook / Record', 'max_marks' => 10],
                ['key' => 'c4', 'title' => 'Viva-Voce & Game Rules', 'max_marks' => 10],
                ['key' => 'c5', 'title' => 'Sportsmanship & Attendance', 'max_marks' => 5]
            ],
            'total_max' => 50
        ];

        // Lesson Plans
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
            ->orderBy('day_no', 'asc')
            ->get();

        if ($lessonPlans->count() < 10) {
            $this->generate30HourLessonPlan($batchSubject, $hpCourseFile);
            $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
                ->orderBy('day_no', 'asc')
                ->get();
        }

        // Fetch Official TEAMS Uploaded Subject Attendance & Manual Logs
        $subjectOfficialAttendance = DB::table('subject_official_attendances')
            ->where(function ($query) use ($subjectId, $batchSubject) {
                $query->where('batch_subject_id', $subjectId)
                      ->orWhere(function ($q) use ($batchSubject) {
                          $q->where('subject_code', $batchSubject->subject_code)
                            ->where('classroom_id', $batchSubject->classroom_id);
                      });
            })
            ->get()
            ->keyBy('reg_no');

        // Attendance Records
        $attendanceData = DB::table('student_attendance')
            ->where('subject_code', $batchSubject->subject_code)
            ->get()
            ->groupBy('reg_no');

        // Continuous Activity Evaluations
        $activityEvals = R26HealthPhysicalEvaluation::where('batch_subject_id', $subjectId)
            ->get()
            ->groupBy('reg_no');

        // Physical Fitness Tests CA1 & CA2
        $fitnessTests = R26HealthPhysicalFitnessTest::where('batch_subject_id', $subjectId)
            ->get()
            ->groupBy('reg_no');

        // Check if any CA1 record specifically configured for standard scaled_40 mode
        $series1Mode = 'direct_15'; // Default to direct 15M mode for accidental 15M entry support
        foreach ($fitnessTests as $testGroup) {
            $ca1Item = $testGroup->where('test_no', 'CA1')->first();
            if ($ca1Item && isset($ca1Item->criteria_json['mode']) && $ca1Item->criteria_json['mode'] === 'scaled_40') {
                $series1Mode = 'scaled_40';
                break;
            }
        }

        // Open Ended Experiment Evaluations (50M -> 10M)
        $openEndedEvals = R26OpenEndedEvaluation::where('batch_subject_id', $subjectId)
            ->get()
            ->keyBy('reg_no');

        // ESE Marks
        $eseMarks = R26HealthPhysicalEseMark::where('batch_subject_id', $subjectId)
            ->get()
            ->keyBy('reg_no');

        // Student Results Computation (60 CIE + 40 ESE = 100)
        // CIE Breakdown: Attendance (5M) + Continuous Evaluation (30M from 50M) + Series Tests (15M from CA1 15M + CA2 15M) + Open Ended (10M from 50M) = 60M
        $studentResults = $this->computeStudentResults(
            $students,
            $subjectOfficialAttendance,
            $attendanceData,
            $activityEvals,
            $fitnessTests,
            $openEndedEvals,
            $eseMarks,
            $series1Mode
        );

        // Assigned Staff
        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation', 'staff_profiles.mobile_no')
            ->get();

        // Surveys for Indirect Attainment
        $exitSurvey = DB::table('course_exit_surveys')
            ->where('batch_subject_id', $subjectId)
            ->orderBy('created_at', 'desc')
            ->first();

        $exitSurveyResponses = collect();
        if ($exitSurvey) {
            $exitSurveyResponses = DB::table('student_course_exit_responses')
                ->where('exit_survey_id', $exitSurvey->id)
                ->get();
        }

        $midSemSurvey = DB::table('mid_semester_surveys')
            ->where('batch_subject_id', $subjectId)
            ->orderBy('created_at', 'desc')
            ->first();

        $midSemResponses = collect();
        if ($midSemSurvey) {
            $midSemResponses = DB::table('student_survey_responses')
                ->where('survey_id', $midSemSurvey->id)
                ->get();
        }

        // CO-PO Matrix & Attainment Calculation
        $copoPayload = $hpCourseFile->parsed_copo ?: [];
        $mappings = $copoPayload['mappings'] ?? [];

        if (empty($mappings)) {
            $mappings = [
                'CO1' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                'CO2' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                'CO3' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2'],
                'CO4' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'-', 'PO4'=>'-', 'PO5'=>'3', 'PO6'=>'3', 'PO7'=>'2', 'PO8'=>'3', 'PO9'=>'3', 'PO10'=>'2', 'PO11'=>'2']
            ];
        }

        $cf = \App\Models\CourseFile::where('batch_subject_id', $subjectId)->first();
        $settings = [];
        if ($cf && $cf->attainment_settings) {
            $settings = is_string($cf->attainment_settings) ? json_decode($cf->attainment_settings, true) : $cf->attainment_settings;
        }
        $eseConfig = $settings['ese_config'] ?? [];
        $cieThreshold = (float)($eseConfig['cie_threshold_percent'] ?? 50.0);
        $targetStudentPercent = (float)($eseConfig['target_student_percent'] ?? 70.0);
        $lvl3Val = (float)($eseConfig['level3_percent'] ?? $targetStudentPercent);
        $lvl2Val = (float)($eseConfig['level2_percent'] ?? max(0, $targetStudentPercent - 10));
        $lvl1Val = (float)($eseConfig['level1_percent'] ?? max(0, $targetStudentPercent - 20));

        $totalStudents = max(1, $studentResults->count());
        $directStats = [];
        $indirectStats = [];
        $combinedStats = [];

        foreach (['CO1', 'CO2', 'CO3', 'CO4'] as $coTag) {
            $attainedCount = $studentResults->filter(function($s) use ($cieThreshold) {
                // Strictly exclude attendance marks from academic outcome attainment
                $academicScore = max(0, ($s['total_cie_marks'] ?? 0) - ($s['att_marks'] ?? 0)) + ($s['total_ese'] ?? 0);
                $maxMarks = max(1, ($s['max_cie_marks'] ?? 50) + ($s['max_ese_marks'] ?? 50) - ($s['max_att_marks'] ?? 0));
                $pct = ($academicScore / $maxMarks) * 100;
                return $pct >= $cieThreshold;
            })->count();

            $percentage = ($attainedCount / $totalStudents) * 100;
            $directLevel = (float)\App\Services\AttainmentService::calculateBatchLevel($percentage, $lvl3Val, $lvl2Val, $lvl1Val);
            
            $directStats[$coTag] = [
                'count' => $attainedCount,
                'percentage' => round($percentage, 1),
                'level' => $directLevel
            ];

            // Indirect attainment from surveys
            $indirectLevel = 2.5;
            $indirectAvg = 2.50;
            $indirectPct = 83.3;

            if ($exitSurveyResponses->count() > 0) {
                if ($coTag === 'CO1') {
                    $indirectAvg = ($exitSurveyResponses->avg('co1_q1') + $exitSurveyResponses->avg('co1_q2')) / 2;
                } elseif ($coTag === 'CO2') {
                    $indirectAvg = ($exitSurveyResponses->avg('co2_q3') + $exitSurveyResponses->avg('co2_q4')) / 2;
                } elseif ($coTag === 'CO3') {
                    $indirectAvg = ($exitSurveyResponses->avg('co3_q5') + $exitSurveyResponses->avg('co3_q6')) / 2;
                } else {
                    $indirectAvg = ($exitSurveyResponses->avg('co4_q7') + $exitSurveyResponses->avg('co4_q8') + $exitSurveyResponses->avg('co4_q9')) / 3;
                }
                $indirectPct = ($indirectAvg / 3.0) * 100;
                $indirectLevel = (float)\App\Services\AttainmentService::calculateBatchLevel($indirectPct, $lvl3Val, $lvl2Val, $lvl1Val);
            }
            $indirectRating = \App\Services\AttainmentService::getLevelLabel((int)round($indirectLevel));

            $indirectStats[$coTag] = [
                'avg_score' => round($indirectAvg, 2),
                'percentage' => round($indirectPct, 1),
                'level' => $indirectLevel,
                'rating' => $indirectRating
            ];

            $combinedLevel = \App\Services\AttainmentService::calculateOverallAttainment($directLevel, $indirectLevel, 0.80, 0.20);
            $combinedStats[$coTag] = $combinedLevel;
        }

        $poAttainments = [];
        for ($p = 1; $p <= 11; $p++) {
            $poName = "PO" . $p;
            $sumWeight = 0;
            $sumAttainment = 0;

            foreach (['CO1', 'CO2', 'CO3', 'CO4'] as $coTag) {
                $correlation = isset($mappings[$coTag][$poName]) && is_numeric($mappings[$coTag][$poName]) ? (int)$mappings[$coTag][$poName] : 0;
                if ($correlation > 0) {
                    $sumWeight += $correlation;
                    $sumAttainment += $combinedStats[$coTag] * $correlation;
                }
            }

            $poAttainments[$poName] = [
                'value' => $sumWeight > 0 ? round($sumAttainment / $sumWeight, 2) : 0.0,
                'weight' => $sumWeight
            ];
        }

        // All Revision 2026 Health & Physical Classes for Quick Switching
        $allHpClasses = BatchSubject::where('syllabus_revision_code', 'REV2026')
            ->where(function($q) {
                $q->where('subject_code', 'LIKE', '%1009%')
                  ->orWhere('subject_name', 'LIKE', '%Health%')
                  ->orWhere('subject_name', 'LIKE', '%Physical%');
            })
            ->orderBy('classroom_id')
            ->get(['id', 'classroom_id', 'subject_code', 'subject_name']);

        return view('r26_health_physical.virtual_classroom_health_physical', compact(
            'batchSubject',
            'classroom',
            'students',
            'hpCourseFile',
            'evalScheme',
            'lessonPlans',
            'studentResults',
            'activityEvals',
            'fitnessTests',
            'openEndedEvals',
            'series1Mode',
            'subjectOfficialAttendance',
            'eseMarks',
            'assignedStaff',
            'mappings',
            'directStats',
            'indirectStats',
            'combinedStats',
            'poAttainments',
            'midSemSurvey',
            'exitSurvey',
            'midSemResponses',
            'exitSurveyResponses',
            'allHpClasses'
        ));
    }

    /**
     * Printable Reports for Health & Physical Education
     */
    public function printReport($subjectId, $type)
    {
        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get();
        if ($students->isEmpty()) {
            $students = Student::where('branch', $batchSubject->branch)
                ->where('admission_year', $batchSubject->batch_year)
                ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
                ->get();
        }
        $hpCourseFile = R26HealthPhysicalCourseFile::where('batch_subject_id', $subjectId)->first();
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)->orderBy('day_no')->get();
        $activityEvals = R26HealthPhysicalEvaluation::where('batch_subject_id', $subjectId)->get()->groupBy('reg_no');
        $fitnessTests = R26HealthPhysicalFitnessTest::where('batch_subject_id', $subjectId)->get()->groupBy('reg_no');
        $openEndedEvals = R26OpenEndedEvaluation::where('batch_subject_id', $subjectId)->get()->keyBy('reg_no');
        $eseMarks = R26HealthPhysicalEseMark::where('batch_subject_id', $subjectId)->get()->keyBy('reg_no');

        // Check Series 1 Mode
        $series1Mode = 'direct_15';
        foreach ($fitnessTests as $testGroup) {
            $ca1Item = $testGroup->where('test_no', 'CA1')->first();
            if ($ca1Item && isset($ca1Item->criteria_json['mode']) && $ca1Item->criteria_json['mode'] === 'scaled_40') {
                $series1Mode = 'scaled_40';
                break;
            }
        }

        // Also compute student results for consolidated reports
        $evalScheme = $hpCourseFile->parsed_eval_scheme ?: [
            'day_work' => [
                ['key' => 'c1', 'title' => 'Physical Fitness & Warm-Up', 'max_marks' => 10],
                ['key' => 'c2', 'title' => 'Skill Execution & Technique', 'max_marks' => 15],
                ['key' => 'c3', 'title' => 'Activity Logbook / Record', 'max_marks' => 10],
                ['key' => 'c4', 'title' => 'Viva-Voce & Game Rules', 'max_marks' => 10],
                ['key' => 'c5', 'title' => 'Sportsmanship & Attendance', 'max_marks' => 5]
            ]
        ];

        // Fetch Official TEAMS Uploaded Subject Attendance
        $subjectOfficialAttendance = DB::table('subject_official_attendances')
            ->where(function ($query) use ($subjectId, $batchSubject) {
                $query->where('batch_subject_id', $subjectId)
                      ->orWhere(function ($q) use ($batchSubject) {
                          $q->where('subject_code', $batchSubject->subject_code)
                            ->where('classroom_id', $batchSubject->classroom_id);
                      });
            })
            ->get()
            ->keyBy('reg_no');

        // Attendance Data
        $attendanceData = DB::table('student_attendance')
            ->where('subject_code', $batchSubject->subject_code)
            ->get()
            ->groupBy('reg_no');

        // Assigned Staff
        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation', 'staff_profiles.mobile_no')
            ->get();

        $studentResults = $this->computeStudentResults(
            $students,
            $subjectOfficialAttendance,
            $attendanceData,
            $activityEvals,
            $fitnessTests,
            $openEndedEvals,
            $eseMarks,
            $series1Mode
        );

        // Surveys for Indirect Attainment Report
        $exitSurvey = DB::table('course_exit_surveys')
            ->where('batch_subject_id', $subjectId)
            ->orderBy('created_at', 'desc')
            ->first();

        $exitSurveyResponses = collect();
        if ($exitSurvey) {
            $exitSurveyResponses = DB::table('student_course_exit_responses')
                ->where('exit_survey_id', $exitSurvey->id)
                ->get();
        }

        $midSemSurvey = DB::table('mid_semester_surveys')
            ->where('batch_subject_id', $subjectId)
            ->orderBy('created_at', 'desc')
            ->first();

        $midSemResponses = collect();
        if ($midSemSurvey) {
            $midSemResponses = DB::table('student_survey_responses')
                ->where('survey_id', $midSemSurvey->id)
                ->get();
        }

        return view('r26_health_physical.reports_print', compact(
            'batchSubject', 'classroom', 'students', 'hpCourseFile', 'lessonPlans',
            'activityEvals', 'fitnessTests', 'openEndedEvals', 'eseMarks', 'studentResults', 'evalScheme', 'type',
            'exitSurvey', 'exitSurveyResponses', 'midSemSurvey', 'midSemResponses',
            'attendanceData', 'assignedStaff', 'series1Mode'
        ));
    }

    /**
     * Compute consolidated CIE (60M = 5 Att + 30 CE + 15 Series + 10 Open Ended), ESE (40M), and SBTE Final Grade.
     * All CIE and converted marks are strictly rounded off to whole numbers (no decimals).
     */
    private function computeStudentResults(
        $students,
        $subjectOfficialAttendance,
        $attendanceData,
        $activityEvals,
        $fitnessTests,
        $openEndedEvals,
        $eseMarks,
        $series1Mode
    ) {
        return $students->map(function ($student) use (
            $subjectOfficialAttendance,
            $attendanceData,
            $activityEvals,
            $fitnessTests,
            $openEndedEvals,
            $eseMarks,
            $series1Mode
        ) {
            $regNo = $student->reg_no;

            // 1. Attendance (Teams Upload / Log / Override -> Max 5M)
            $stOfficial = $subjectOfficialAttendance->get($regNo);
            $teamsUploadedPct = null;
            $overridePct = null;
            if ($stOfficial) {
                if ($stOfficial->teams_percentage !== null) {
                    $teamsUploadedPct = (float)$stOfficial->teams_percentage;
                } elseif ($stOfficial->final_percentage !== null && $stOfficial->override_percentage === null) {
                    $teamsUploadedPct = (float)$stOfficial->final_percentage;
                }
                if ($stOfficial->override_percentage !== null) {
                    $overridePct = (float)$stOfficial->override_percentage;
                }
            }

            $stAtt = $attendanceData->get($regNo, collect());
            $totalAtt = $stAtt->count();
            $present = $stAtt->whereIn('status', ['Present', 'Late'])->count();
            $logAttPct = $totalAtt > 0 ? round(($present / $totalAtt) * 100, 1) : null;

            $rawAttPercentage = $teamsUploadedPct !== null ? $teamsUploadedPct : $logAttPct;
            $effectivePct = $overridePct !== null ? $overridePct : $rawAttPercentage;

            $attMarks = 0;
            if ($effectivePct !== null) {
                if ($effectivePct >= 90) { $attMarks = 5; }
                elseif ($effectivePct >= 80) { $attMarks = 4; }
                elseif ($effectivePct >= 75) { $attMarks = 3; }
                elseif ($effectivePct >= 70) { $attMarks = 2; }
                elseif ($effectivePct >= 60) { $attMarks = 1; }
                else { $attMarks = 0; }
            }

            // 2. Continuous Evaluation (50M -> Converted to 30M, rounded off)
            $stActs = $activityEvals->get($regNo, collect());
            $stEval = $stActs->first();
            $avgScore50 = $stEval ? floatval($stEval->total_score_50) : 0.0;
            $activityMarks = (int)round(($avgScore50 / 50.0) * 30.0);

            // 3. Series Tests CA1 & CA2 (40M -> 15M each, then averaged to 15M, rounded off)
            // Preserves accidental 15M direct entry for Series 1 if direct_15 mode is active
            $stTests = $fitnessTests->get($regNo, collect());
            $ca1 = $stTests->where('test_no', 'CA1')->first();
            $ca2 = $stTests->where('test_no', 'CA2')->first();

            $ca1Absent = $ca1 ? (bool)$ca1->is_absent : false;
            $ca2Absent = $ca2 ? (bool)$ca2->is_absent : false;

            $c1Mode = $ca1 ? ($ca1->criteria_json['mode'] ?? $series1Mode) : $series1Mode;
            $c2Mode = $ca2 ? ($ca2->criteria_json['mode'] ?? 'scaled_40') : 'scaled_40';

            if ($ca1 && !$ca1Absent) {
                if ($c1Mode === 'direct_15') {
                    $ca1Raw = floatval($ca1->criteria_json['raw_score'] ?? round(($ca1->total_score_40 / 40.0) * 15.0, 1));
                    $ca1ConvExact = min(15.0, max(0.0, $ca1Raw));
                } else {
                    $ca1Raw = floatval($ca1->total_score_40);
                    $ca1ConvExact = ($ca1Raw / 40.0) * 15.0;
                }
            } else {
                $ca1Raw = 0.0;
                $ca1ConvExact = 0.0;
            }
            $ca1Conv = (int)round($ca1ConvExact);

            if ($ca2 && !$ca2Absent) {
                if ($c2Mode === 'direct_15') {
                    $ca2Raw = floatval($ca2->criteria_json['raw_score'] ?? round(($ca2->total_score_40 / 40.0) * 15.0, 1));
                    $ca2ConvExact = min(15.0, max(0.0, $ca2Raw));
                } else {
                    $ca2Raw = floatval($ca2->total_score_40);
                    $ca2ConvExact = ($ca2Raw / 40.0) * 15.0;
                }
            } else {
                $ca2Raw = 0.0;
                $ca2ConvExact = 0.0;
            }
            $ca2Conv = (int)round($ca2ConvExact);

            // Final Series (15M): average of CA1 (15M) and CA2 (15M), rounded off
            $testMarks = (int)round(($ca1ConvExact + $ca2ConvExact) / 2.0);

            // 4. Open Ended Experiment (50M -> Converted to 10M, rounded off)
            $stOpen = $openEndedEvals->get($regNo);
            $openEnded50 = $stOpen ? (int)round(floatval($stOpen->total_score_50)) : 0;
            $openEndedMarks = (int)round(($openEnded50 / 50.0) * 10.0);

            // 5. Total CIA Marks (Max 60: 5 Att + 30 CE + 15 Series + 10 Open Ended)
            $totalCieMarks = (int)round($attMarks + $activityMarks + $testMarks + $openEndedMarks);
            if ($totalCieMarks > 60) {
                $totalCieMarks = 60;
            }

            // 6. ESE Marks (Max 40)
            $stEse = $eseMarks->get($regNo);
            $fScore = $stEse ? floatval($stEse->fitness_test_score) : 0.0;
            $sScore = $stEse ? floatval($stEse->skill_demo_score) : 0.0;
            $vScore = $stEse ? floatval($stEse->viva_score) : 0.0;
            $rScore = $stEse ? floatval($stEse->record_score) : 0.0;
            $eseAbsent = $stEse ? (bool)$stEse->is_absent : false;
            $totalEseRaw = ($stEse && !$eseAbsent) ? ($stEse->total_ese_40 > 0 ? floatval($stEse->total_ese_40) : ($fScore + $sScore + $vScore + $rScore)) : 0.0;
            $totalEse = (int)round($totalEseRaw);

            // 7. Grand Total (100M) & SBTE Final Grade
            $totalCourseMarks = (int)round($totalCieMarks + $totalEse);
            $isPassed = ($totalEse >= 16 && $totalCieMarks >= 24 && $totalCourseMarks >= 40);

            if ($eseAbsent) {
                $grade = 'AB';
            } elseif ($totalCieMarks < 24 || ($totalEse > 0 && $totalEse < 16)) {
                $grade = 'F';
            } elseif ($totalCourseMarks >= 90) {
                $grade = 'S';
            } elseif ($totalCourseMarks >= 80) {
                $grade = 'A';
            } elseif ($totalCourseMarks >= 70) {
                $grade = 'B';
            } elseif ($totalCourseMarks >= 60) {
                $grade = 'C';
            } elseif ($totalCourseMarks >= 50) {
                $grade = 'D';
            } elseif ($totalCourseMarks >= 40) {
                $grade = 'E';
            } else {
                $grade = 'F';
            }

            return [
                'reg_no' => $student->reg_no,
                'sbte_reg_no' => $student->sbte_reg_no ?? $student->reg_no,
                'name' => $student->name,
                'roll_no' => $student->roll_no,
                'total_sessions' => $totalAtt ?: 30,
                'attended_sessions' => $present ?: ($totalAtt ?: 30),
                'raw_att_percentage' => $rawAttPercentage,
                'attendance_override_pct' => $overridePct,
                'att_percentage' => $effectivePct !== null ? $effectivePct : 0.0,
                'att_marks' => $attMarks,
                'activity_total_50' => (int)round($avgScore50),
                'activity_score_50' => (int)round($avgScore50),
                'activity_marks' => $activityMarks,
                'ca1_raw' => $ca1Raw,
                'ca1_conv' => $ca1Conv,
                'ca1_absent' => $ca1Absent,
                'ca1_mode' => $c1Mode,
                'ca2_raw' => $ca2Raw,
                'ca2_conv' => $ca2Conv,
                'ca2_absent' => $ca2Absent,
                'ca2_mode' => $c2Mode,
                'test_marks' => $testMarks,
                'open_ended_50' => $openEnded50,
                'open_ended_marks' => $openEndedMarks,
                'total_cie_marks' => $totalCieMarks,
                'ese_fitness' => $fScore,
                'ese_skill' => $sScore,
                'ese_viva' => $vScore,
                'ese_record' => $rScore,
                'ese_absent' => $eseAbsent,
                'total_ese' => $totalEse,
                'total_course_marks' => $totalCourseMarks,
                'is_passed' => $isPassed,
                'grade' => $grade,
            ];
        });
    }

    /**
     * View/Stream Uploaded Syllabus PDF
     */
    public function viewSyllabus($subjectId)
    {
        $hpCourseFile = R26HealthPhysicalCourseFile::where('batch_subject_id', $subjectId)->first();
        if (!$hpCourseFile || !$hpCourseFile->syllabus_pdf_path) {
            abort(404, 'Syllabus PDF not uploaded for this course.');
        }

        $path = str_replace('/storage/', '', $hpCourseFile->syllabus_pdf_path);

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            $filePath = \Illuminate\Support\Facades\Storage::disk('public')->path($path);
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . ($hpCourseFile->course_code ?: 'HP') . '_Syllabus.pdf"'
            ]);
        }

        abort(404, 'Syllabus file not found on storage.');
    }

    /**
     * Upload & Parse Health and Physical Education Syllabus PDF
     */
    public function uploadSyllabus(Request $request, $subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.']);
        }

        $batchSubject = BatchSubject::find($subjectId);
        if (!$batchSubject) {
            return response()->json(['status' => 'ERROR', 'message' => 'Subject not found.']);
        }

        $request->validate([
            'syllabus_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        try {
            $file = $request->file('syllabus_file');
            $path = $file->store('r26_health_physical_syllabi', 'public');

            $pyPath = base_path('app/Services/r26_health_physical_syllabus_parser.py');
            $fullPdfPath = storage_path('app/public/' . $path);
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $command = "python " . escapeshellarg($pyPath) . " " . escapeshellarg($fullPdfPath) . " 2>&1";
            } else {
                $command = "PYTHONIOENCODING=utf-8 PYTHONPATH=/home/carmel/.local/lib/python3.14/site-packages:\$PYTHONPATH /usr/bin/python3 " . escapeshellarg($pyPath) . " " . escapeshellarg($fullPdfPath) . " 2>&1";
            }
            $jsonOutput = shell_exec($command);

            $parsedResult = json_decode($jsonOutput, true);
            if (!$parsedResult || ($parsedResult['status'] ?? '') === 'ERROR') {
                $errDetail = $parsedResult['message'] ?? trim($jsonOutput ?: 'No output from Python parser.');
                throw new \Exception('Failed to parse Health & Physical syllabus PDF: ' . $errDetail);
            }

            $data = $parsedResult['data'];

            $hpCourseFile = R26HealthPhysicalCourseFile::updateOrCreate(
                ['batch_subject_id' => $subjectId],
                [
                    'syllabus_pdf_path' => $path,
                    'program' => $data['program'] ?? 'Engineering',
                    'course_title' => $data['course_title'] ?? 'Health and Physical Education',
                    'course_code' => $batchSubject->subject_code ?: ($data['course_code'] ?? '1009'),
                    'semester' => 'I',
                    'type_of_course' => 'Health & Physical',
                    'teaching_scheme' => $data['teaching_scheme'] ?? '0:0:2:0',
                    'contact_hours' => $data['total_hours'] ?? 30,
                    'credits' => $data['credits'] ?? 1.0,
                    'cie_marks' => $data['cie_marks'] ?? 60,
                    'ese_marks' => $data['ese_marks'] ?? 40,
                    'parsed_cos' => $data['cos'] ?? [],
                    'parsed_activities' => $data['activities'] ?? [],
                    'parsed_copo' => [
                        'credit' => $data['credits'] ?? 1.0,
                        'l_t_p_r' => $data['teaching_scheme'] ?? '0:0:2:0',
                        'cie_marks' => $data['cie_marks'] ?? 60,
                        'ese_marks' => $data['ese_marks'] ?? 40,
                        'total_hours' => $data['total_hours'] ?? 30,
                        'mappings' => $data['copo_matrix'] ?? []
                    ],
                    'parsed_eval_scheme' => $data['eval_scheme'] ?? []
                ]
            );

            // Auto-generate 30-Hour Lesson Plan
            $this->generate30HourLessonPlan($batchSubject, $hpCourseFile);

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'Health & Physical Education syllabus uploaded & parsed successfully! Dynamic evaluation titles updated.',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Save Continuous Fitness & Activity Log Marks (Dynamic criteria based on uploaded PDF)
     * All inputs and totals are saved as clean whole numbers with prioritized record book allocation.
     */
    public function saveActivityMarks(Request $request, $subjectId)
    {
        $request->validate([
            'activity_no' => 'required|string',
            'activity_title' => 'nullable|string',
            'marks_data' => 'required|array'
        ]);

        $actNo = $request->input('activity_no');
        $actTitle = $request->input('activity_title');
        $marksData = $request->input('marks_data');
        $assessorMobile = Session::get('mobileNo');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $c1 = round(floatval($row['c1'] ?? 0));
            $c2 = round(floatval($row['c2'] ?? 0));
            $c3 = round(floatval($row['c3'] ?? 0));
            $c4 = round(floatval($row['c4'] ?? 0));
            $c5 = round(floatval($row['c5'] ?? 0));
            $c6 = round(floatval($row['c6'] ?? 0));
            
            $total50 = isset($row['total_score_50']) && $row['total_score_50'] !== '' && $row['total_score_50'] !== null
                ? min(50, max(0, round(floatval($row['total_score_50']))))
                : min(50, max(0, $c1 + $c2 + $c3 + $c4 + $c5 + $c6));

            R26HealthPhysicalEvaluation::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'activity_no' => $actNo,
                    'reg_no' => $regNo
                ],
                [
                    'activity_title' => $actTitle,
                    'criteria_json' => [
                        'c1' => $c1, 'c2' => $c2, 'c3' => $c3, 'c4' => $c4, 'c5' => $c5, 'c6' => $c6
                    ],
                    'c1' => $c1, 'c2' => $c2, 'c3' => $c3, 'c4' => $c4, 'c5' => $c5, 'c6' => $c6,
                    'total_score_50' => $total50,
                    'assessor_mobile_no' => $assessorMobile
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Continuous evaluation marks saved successfully!']);
    }

    /**
     * Save Physical Fitness & Skill Test Marks (CA1 & CA2)
     * Supports both standard 40M mode and accidental 15M direct mode.
     */
    public function saveFitnessTestMarks(Request $request, $subjectId)
    {
        $request->validate([
            'test_no' => 'required|string',
            'mode' => 'nullable|string',
            'marks_data' => 'required|array'
        ]);

        $testNo = $request->input('test_no');
        $mode = $request->input('mode', ($testNo === 'CA1' ? 'direct_15' : 'scaled_40'));
        $marksData = $request->input('marks_data');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $isAbsent = !empty($row['is_absent']);
            $rawScore = floatval($row['raw_score'] ?? ($row['total_score_40'] ?? 0));

            if ($isAbsent) {
                $total40 = 0.00;
                $rawScore = 0.00;
            } elseif ($mode === 'direct_15') {
                $rawScore = min(15.0, max(0.0, $rawScore));
                $total40 = round(($rawScore / 15.0) * 40.0, 2);
            } else {
                $rawScore = min(40.0, max(0.0, $rawScore));
                $total40 = $rawScore;
            }

            R26HealthPhysicalFitnessTest::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'test_no' => $testNo,
                    'reg_no' => $regNo
                ],
                [
                    'criteria_json' => [
                        'raw_score' => $rawScore,
                        'mode' => $mode
                    ],
                    'total_score_40' => $total40,
                    'is_absent' => $isAbsent
                ]
            );
        }

        $modeLabel = ($mode === 'direct_15') ? 'Direct 15M Mode' : 'Standard 40M Mode';
        return response()->json(['status' => 'SUCCESS', 'message' => "Physical Fitness {$testNo} test scores saved successfully! ({$modeLabel})"]);
    }

    private function computeAttendanceMark(float $percentage): float
    {
        if ($percentage >= 90) return 5.0;
        if ($percentage >= 80) return 4.0;
        if ($percentage >= 75) return 3.0;
        if ($percentage >= 70) return 2.0;
        if ($percentage >= 60) return 1.0;
        return 0.0;
    }

    /**
     * Persist or clear an attendance override without writing NULL into non-nullable columns.
     */
    private function persistAttendanceOverride(BatchSubject $batchSubject, string $regNo, $rawOverride): array
    {
        $overridePct = ($rawOverride !== null && $rawOverride !== '')
            ? min(100.0, max(0.0, floatval($rawOverride)))
            : null;

        if ($overridePct !== null) {
            $attMark = $this->computeAttendanceMark($overridePct);

            DB::table('subject_official_attendances')->updateOrInsert(
                [
                    'batch_subject_id' => $batchSubject->id,
                    'reg_no' => $regNo
                ],
                [
                    'subject_code' => $batchSubject->subject_code,
                    'classroom_id' => $batchSubject->classroom_id,
                    'override_percentage' => $overridePct,
                    'override_mark' => $attMark,
                    'final_percentage' => $overridePct,
                    'final_mark' => $attMark,
                    'updated_at' => now()
                ]
            );

            return [$overridePct, $attMark];
        }

        $existing = DB::table('subject_official_attendances')
            ->where('batch_subject_id', $batchSubject->id)
            ->where('reg_no', $regNo)
            ->first();

        if ($existing) {
            $restoredPct = $existing->teams_percentage !== null ? (float)$existing->teams_percentage : 0.0;
            $restoredMark = $existing->teams_percentage !== null
                ? ($existing->attendance_mark !== null ? (float)$existing->attendance_mark : $this->computeAttendanceMark($restoredPct))
                : 0.0;

            DB::table('subject_official_attendances')
                ->where('id', $existing->id)
                ->update([
                    'override_percentage' => null,
                    'override_mark' => null,
                    'final_percentage' => $restoredPct,
                    'final_mark' => $restoredMark,
                    'updated_at' => now()
                ]);

            return [
                $existing->teams_percentage !== null ? $restoredPct : null,
                $existing->teams_percentage !== null ? $restoredMark : null
            ];
        }

        return [null, null];
    }

    /**
     * Save Attendance Override for Health & Physical Education
     */
    public function saveAttendanceOverride(Request $request, $subjectId)
    {
        $request->validate([
            'reg_no' => 'required|string',
            'override_percentage' => 'nullable|numeric|min:0|max:100'
        ]);

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $regNo = $request->input('reg_no');
        [$effectivePct, $attMark] = $this->persistAttendanceOverride(
            $batchSubject,
            $regNo,
            $request->input('override_percentage')
        );

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Attendance override updated successfully!',
            'effective_pct' => $effectivePct,
            'att_mark' => $attMark
        ]);
    }

    /**
     * Bulk Save CIE Register
     */
    public function saveCieRegister(Request $request, $subjectId)
    {
        $batchSubject = BatchSubject::findOrFail($subjectId);
        $rows = $request->input('rows', []);

        foreach ($rows as $row) {
            $regNo = $row['reg_no'] ?? null;
            if (!$regNo) continue;

            // Attendance Override
            if (array_key_exists('attendance_override_pct', $row)) {
                $this->persistAttendanceOverride($batchSubject, $regNo, $row['attendance_override_pct']);
            }

            // Open Ended Experiment Mark (50M -> 10M)
            if (array_key_exists('open_ended_50', $row)) {
                $oeRaw = ($row['open_ended_50'] !== '' && $row['open_ended_50'] !== null)
                    ? min(50, max(0, (int)round(floatval($row['open_ended_50']))))
                    : 0;
                R26OpenEndedEvaluation::updateOrCreate(
                    [
                        'batch_subject_id' => $subjectId,
                        'reg_no' => $regNo
                    ],
                    [
                        'project_title' => 'Health & Physical Open Ended Experiment',
                        'total_score_50' => $oeRaw,
                        'assessor_mobile_no' => Session::get('mobileNo')
                    ]
                );
            }

            // ESE Mark if provided
            if (isset($row['total_ese']) && $row['total_ese'] !== '' && $row['total_ese'] !== null) {
                $eseTotal = min(40, max(0, (int)round(floatval($row['total_ese']))));
                R26HealthPhysicalEseMark::updateOrCreate(
                    [
                        'batch_subject_id' => $subjectId,
                        'reg_no' => $regNo
                    ],
                    [
                        'fitness_test_score' => round($eseTotal * 0.25, 1),
                        'skill_demo_score' => round($eseTotal * 0.25, 1),
                        'viva_score' => round($eseTotal * 0.25, 1),
                        'record_score' => round($eseTotal * 0.25, 1),
                        'total_ese_40' => $eseTotal,
                        'is_absent' => !empty($row['ese_absent'])
                    ]
                );
            }
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'CIE Register saved successfully!']);
    }

    /**
     * Save ESE Marks for Health and Physical Education (Max 40)
     */
    public function saveEseMarks(Request $request, $subjectId)
    {
        $request->validate([
            'marks_data' => 'required|array'
        ]);

        $marksData = $request->input('marks_data');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $f = floatval($row['fitness_test_score'] ?? 0);
            $s = floatval($row['skill_demo_score'] ?? 0);
            $v = floatval($row['viva_score'] ?? 0);
            $r = floatval($row['record_score'] ?? 0);
            $total40 = $f + $s + $v + $r;
            $isAbsent = !empty($row['is_absent']);

            R26HealthPhysicalEseMark::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'reg_no' => $regNo
                ],
                [
                    'fitness_test_score' => $f,
                    'skill_demo_score' => $s,
                    'viva_score' => $v,
                    'record_score' => $r,
                    'total_ese_40' => $isAbsent ? 0.00 : $total40,
                    'is_absent' => $isAbsent
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'ESE marks saved successfully!']);
    }

    /**
     * Auto Generate 30-Hour Health & Physical Education Lesson Plan
     */
    private function generate30HourLessonPlan($batchSubject, $hpFile)
    {
        LessonPlan::where('batch_subject_id', $batchSubject->id)->delete();

        // 30-Hour Schedule structured with all syllabus topics + 2 Series Tests
        $schedule = [
            // CO1 & CO2 (Hours 1 - 14)
            ['title' => 'Orientation, Body Mass Index (BMI) & Posture Assessment', 'co_id' => 'CO1', 'hours' => 3],
            ['title' => 'Warming-Up Protocols & General Physical Fitness Drills', 'co_id' => 'CO2', 'hours' => 3],
            ['title' => 'Calisthenics, Aerobics & Cardiovascular Endurance Activities', 'co_id' => 'CO2', 'hours' => 4],
            ['title' => 'Athletic Events: Sprint, Distance Running & Relay Technique', 'co_id' => 'CO2', 'hours' => 4],
            // Series Test I (Hour 15)
            ['title' => 'Series Test I (Continuous Fitness & Theory Evaluation)', 'co_id' => 'CO2', 'hours' => 1, 'is_test' => true],
            // CO3 & CO4 (Hours 16 - 29)
            ['title' => 'Major Games Skill Practice (Volleyball / Football / Basketball / Badminton)', 'co_id' => 'CO3', 'hours' => 6],
            ['title' => 'Yogic Asanas, Pranayama & Relaxation Techniques for Stress Relief', 'co_id' => 'CO4', 'hours' => 3],
            ['title' => 'First Aid, CPR Fundamentals & Sports Injury Management', 'co_id' => 'CO4', 'hours' => 3],
            ['title' => 'Fitness Test Evaluation & Logbook Submission', 'co_id' => 'CO4', 'hours' => 2],
            // Series Test II (Hour 30)
            ['title' => 'Series Test II (Practical & Comprehensive Skill Evaluation)', 'co_id' => 'CO4', 'hours' => 1, 'is_test' => true],
        ];

        $currentHour = 1;
        $startDate = now();

        foreach ($schedule as $act) {
            $title = $act['title'];
            $coTag = $act['co_id'];
            $hrs = $act['hours'];
            $isTest = !empty($act['is_test']);

            for ($h = 1; $h <= $hrs; $h++) {
                $topicStr = $isTest ? $title : "{$title} (Session {$h}/{$hrs})";
                $proposedDate = $startDate->copy()->addDays($currentHour)->toDateString();

                LessonPlan::create([
                    'batch_subject_id' => $batchSubject->id,
                    'day_no' => $currentHour,
                    'planned_date' => $proposedDate,
                    'proposed_date' => $proposedDate,
                    'actual_date' => null,
                    'topic_content' => $topicStr,
                    'slo' => $isTest ? 'Evaluate physical fitness and practical sports skills' : 'Execute practical physical fitness drills and posture techniques',
                    'co_tag' => $coTag,
                    'co_id' => $coTag,
                    'allocated_hours' => 1,
                    'taxonomy' => 'Apply',
                    'mode' => 'P',
                    'pedagogy' => $isTest ? 'Series Evaluation Test' : 'Physical Practical Session',
                    'sub_batch' => 'Whole',
                    'status' => 'Pending'
                ]);
                $currentHour++;
            }
        }
    }

    /**
     * Bulk update Lesson Plan
     */
    public function bulkUpdateLessonPlans(Request $request, $subjectId)
    {
        $plans = $request->input('plans', []);
        $parseDate = function($val) {
            if (!$val) return null;
            $val = trim($val);
            if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $val)) {
                try {
                    return \Carbon\Carbon::createFromFormat('d/m/Y', $val)->format('Y-m-d');
                } catch (\Exception $e) {}
            }
            try {
                return \Carbon\Carbon::parse($val)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        };

        foreach ($plans as $id => $data) {
            $actualDate = $parseDate($data['actual_date'] ?? null);
            $proposedDate = $parseDate($data['proposed_date'] ?? null);
            $status = $data['status'] ?? 'Pending';
            if ($actualDate && $status === 'Pending') {
                $status = 'Completed';
            }

            LessonPlan::where('id', $id)->where('batch_subject_id', $subjectId)->update([
                'topic_content' => $data['topic_content'] ?? '',
                'co_tag' => $data['co_tag'] ?? ($data['co_id'] ?? 'CO1'),
                'co_id' => $data['co_tag'] ?? ($data['co_id'] ?? 'CO1'),
                'allocated_hours' => intval($data['allocated_hours'] ?? 1),
                'pedagogy' => $data['pedagogy'] ?? 'Physical Practical Session',
                'proposed_date' => $proposedDate,
                'actual_date' => $actualDate,
                'status' => $status,
            ]);
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Lesson plan updated successfully!']);
    }
}
