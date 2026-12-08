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
use App\Models\R26DrawingCourseFile;
use App\Models\R26DrawingSlotEvaluation;
use App\Models\R26DrawingPracticalTest;
use App\Models\R26DrawingOeeEvaluation;
use App\Models\R26DrawingEseMark;
use App\Models\R26DrawingEvaluation;
use App\Models\StaffProfile;

class R26VirtualClassroomDrawingController extends Controller
{
    /**
     * Main Virtual Drawing Hall Dashboard (Lab Model - 60 CIE + 40 ESE)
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

        // Dedicated redirection for Revision 2026 Practical Lab & Workshop subjects (1004 EL & CT, 2009 / 2009A / 2009B)
        $sCode = $batchSubject->subject_code ?? '';
        $sName = $batchSubject->subject_name ?? '';
        $cId = $batchSubject->classroom_id ?? '';
        $isR26 = ($batchSubject->syllabus_revision_code === 'REV2026' || str_contains($cId, '2026'));

        $is1004ElCt = (str_contains($sCode, '1004') || in_array((string)$subjectId, ['72', '128', '163'])) &&
                      (str_contains($sCode, 'EL') || str_contains($sCode, 'CT') || str_contains($cId, 'EL') || str_contains($cId, 'CT') || in_array((string)$subjectId, ['72', '128', '163']));

        $isWorkshopR26 = $isR26 && (
            str_contains($sCode, '2009') ||
            stripos($sName, 'General Engineering Workshop') !== false ||
            stripos($sName, 'Engineering Workshop') !== false ||
            stripos($sName, 'Workshop Practice') !== false
        );

        if ($is1004ElCt || $isWorkshopR26) {
            return redirect('/r26/classroom/practical/' . $subjectId);
        }

        // Fetch classroom details
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        if (!$classroom) {
            $classroom = R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        }
        if (!$classroom) {
            abort(404, 'Classroom association not found.');
        }

        // Enrolled Students Query
        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no', 'academic_status']);

        // Fetch or Create Drawing Course File Record
        $drawingCourseFile = R26DrawingCourseFile::firstOrCreate(
            ['batch_subject_id' => $subjectId],
            [
                'program' => $classroom->department ?? 'Engineering',
                'course_title' => $batchSubject->subject_name,
                'course_code' => $batchSubject->subject_code,
                'semester' => $classroom->current_semester ?? 'I',
                'type_of_course' => 'Lab',
                'teaching_scheme' => '0:0:3:0',
                'contact_hours' => 45,
                'credits' => 1.5,
                'cie_marks' => 40,
                'ese_marks' => 60,
                'parsed_cos' => [
                    ['id' => 'CO1', 'description' => 'Construct geometrical figures and illustrate development of surfaces.', 'cognitive_level' => 'Apply'],
                    ['id' => 'CO2', 'description' => 'Interpret projections of points and lines, orthographic projections and sectional views.', 'cognitive_level' => 'Apply'],
                    ['id' => 'CO3', 'description' => 'Familiarization in using CAD software and 2D drafting tools.', 'cognitive_level' => 'Apply'],
                    ['id' => 'CO4', 'description' => 'Develop orthographic projections and sectional views in CAD software.', 'cognitive_level' => 'Apply']
                ],
                'parsed_modules' => [
                    ['module_id' => 'I', 'title' => 'Engineering Graphics Fundamentals & Conic Sections', 'hours' => 9.0, 'content' => 'Regular Polygons, Ellipse, Parabola, Development of Surfaces'],
                    ['module_id' => 'II', 'title' => 'Projections & Sectional Views', 'hours' => 12.0, 'content' => 'Projections of Points, Lines, Orthographic Projections, Sectional Views'],
                    ['module_id' => 'III', 'title' => 'Computer Aided Drafting (CAD) Basics', 'hours' => 12.0, 'content' => 'CAD editor, Draw/Modify commands, Line properties, Text, Dimensions'],
                    ['module_id' => 'IV', 'title' => 'CAD 2D Drafting & Plotting', 'hours' => 12.0, 'content' => 'Orthographic components in CAD, Sectional views in CAD, Printing/Plotting']
                ],
                'parsed_exercises' => [
                    ['exercise_no' => 'EXE-01', 'module' => 'Module I', 'title' => 'Drawing Regular Polygons (Pentagon & Hexagon)', 'co_id' => 'CO1', 'hours' => 3.0],
                    ['exercise_no' => 'EXE-02', 'module' => 'Module I', 'title' => 'Drawing Conic Sections (Ellipse by Rectangular & Concentric Circle Method)', 'co_id' => 'CO1', 'hours' => 3.0],
                    ['exercise_no' => 'EXE-03', 'module' => 'Module I', 'title' => 'Drawing Development of Surfaces (Prism & Cylinder)', 'co_id' => 'CO1', 'hours' => 3.0],
                    ['exercise_no' => 'EXE-04', 'module' => 'Module II', 'title' => 'Drawing Basic Projections of Points & Lines in Quadrants', 'co_id' => 'CO2', 'hours' => 6.0],
                    ['exercise_no' => 'EXE-05', 'module' => 'Module II', 'title' => 'Drawing Orthographic Projections & Sectional Views of Engineering Objects', 'co_id' => 'CO2', 'hours' => 6.0],
                    ['exercise_no' => 'EXE-06', 'module' => 'Module III', 'title' => 'CAD Software Basics & Familiarization of Draw and Modify Commands', 'co_id' => 'CO3', 'hours' => 6.0],
                    ['exercise_no' => 'EXE-07', 'module' => 'Module III', 'title' => 'CAD Line Properties, Layers, Text, and Dimensioning Practice', 'co_id' => 'CO3', 'hours' => 6.0],
                    ['exercise_no' => 'EXE-08', 'module' => 'Module IV', 'title' => 'Developing Orthographic Views of Components in CAD', 'co_id' => 'CO4', 'hours' => 6.0],
                    ['exercise_no' => 'EXE-09', 'module' => 'Module IV', 'title' => 'Developing Sectional Views & Plotting CAD Drawings', 'co_id' => 'CO4', 'hours' => 6.0]
                ],
                'parsed_copo' => [
                    'credit' => 1.5,
                    'l_t_p_r' => '0:0:3:0',
                    'cie_marks' => 60,
                    'ese_marks' => 40,
                    'total_hours' => 45,
                    'mappings' => [
                        'CO1' => ['PO1'=>'3', 'PO2'=>'2', 'PO3'=>'3', 'PO4'=>'-', 'PO5'=>'-', 'PO6'=>'-', 'PO7'=>'-', 'PO8'=>'-', 'PO9'=>'-', 'PO10'=>'-', 'PO11'=>'-'],
                        'CO2' => ['PO1'=>'3', 'PO2'=>'3', 'PO3'=>'2', 'PO4'=>'-', 'PO5'=>'-', 'PO6'=>'-', 'PO7'=>'-', 'PO8'=>'-', 'PO9'=>'-', 'PO10'=>'-', 'PO11'=>'-'],
                        'CO3' => ['PO1'=>'2', 'PO2'=>'-', 'PO3'=>'2', 'PO4'=>'3', 'PO5'=>'-', 'PO6'=>'-', 'PO7'=>'-', 'PO8'=>'-', 'PO9'=>'-', 'PO10'=>'-', 'PO11'=>'-'],
                        'CO4' => ['PO1'=>'3', 'PO2'=>'2', 'PO3'=>'3', 'PO4'=>'3', 'PO5'=>'-', 'PO6'=>'-', 'PO7'=>'-', 'PO8'=>'-', 'PO9'=>'-', 'PO10'=>'-', 'PO11'=>'-']
                    ]
                ],
                'parsed_textbooks' => [
                    'Engineering Graphics with AUTOCAD - P I Varghese (VIP Publishers)',
                    'Engineering Graphics - K. C John (PHI Learning)',
                    'Engineering Drawing with CAD Applications - N. D. Bhatt & V. M. Panchal'
                ]
            ]
        );

        // Fetch / Auto-Generate 45-Hour Drawing Lab Lesson Plan
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
            ->orderBy('day_no', 'asc')
            ->get();

        if ($lessonPlans->count() < 15) {
            $this->generate45HourLabLessonPlan($batchSubject, $drawingCourseFile);
            $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
                ->orderBy('day_no', 'asc')
                ->get();
        }

        // Fetch Attendance Records
        $attendanceData = DB::table('student_attendance')
            ->where(function($q) use ($batchSubject) {
                $q->where('subject_code', $batchSubject->subject_code)
                  ->orWhere('subject_code', 'like', '%' . substr($batchSubject->subject_code, -4) . '%');
            })
            ->get()
            ->groupBy('reg_no');

        // Fetch Consolidated Evaluations for R26 Drawing
        $evaluations = R26DrawingEvaluation::where('batch_subject_id', $subjectId)
            ->get()
            ->keyBy('reg_no');

        // Map Students & Compute CIE (40) + ESE (60) = Total (100)
        $studentResults = $students->map(function ($student) use (
            $attendanceData,
            $evaluations,
            $batchSubject
        ) {
            $regNo = $student->reg_no;
            $eval = $evaluations->get($regNo);

            // 1. Attendance Marks (Max 5)
            $stAtt = $attendanceData->get($regNo, collect());
            $totalAtt = $stAtt->count();
            $present = $stAtt->whereIn('status', ['Present', 'Late'])->count();
            $rawAttPercentage = $totalAtt > 0 ? round(($present / $totalAtt) * 100, 2) : null;

            $overridePct = ($eval && $eval->attendance_override_pct !== null) ? (float)$eval->attendance_override_pct : null;
            $effectivePct = $overridePct !== null ? $overridePct : $rawAttPercentage;
            $attMarks = $effectivePct !== null ? R26DrawingEvaluation::calculateAttendanceMarks($effectivePct) : 0.0;

            // 2. Self Learning Continuous Assessment (CA1 - CA4 out of 15 each)
            $ca1 = $eval && $eval->ca1_15 !== null ? (float)$eval->ca1_15 : null;
            $ca2 = $eval && $eval->ca2_15 !== null ? (float)$eval->ca2_15 : null;
            $ca3 = $eval && $eval->ca3_15 !== null ? (float)$eval->ca3_15 : null;
            $ca4 = $eval && $eval->ca4_15 !== null ? (float)$eval->ca4_15 : null;

            // Scaled/Averaged Self Learning out of 15
            $caEntered = [];
            if ($ca1 !== null) $caEntered[] = $ca1;
            if ($ca2 !== null) $caEntered[] = $ca2;
            if ($ca3 !== null) $caEntered[] = $ca3;
            if ($ca4 !== null) $caEntered[] = $ca4;

            if (count($caEntered) > 0) {
                // If any entered, sum of entered divided by 4 (or average of 4 modules)
                $selfLearning15 = round((array_sum($caEntered) / 4.0) * 2) / 2;
            } else {
                $selfLearning15 = 0.0;
            }
            if ($selfLearning15 > 15.0) $selfLearning15 = 15.0;

            // 3. Series Exams (Series 1: CO1 [20] + CO2 [20] = 40M; Series 2: CO3 [20] + CO4 [20] = 40M)
            $s1Absent = $eval ? (bool)$eval->series_1_absent : false;
            $s2Absent = $eval ? (bool)$eval->series_2_absent : false;

            $s1_co1 = $eval && $eval->series_1_co1_20 !== null ? (float)$eval->series_1_co1_20 : null;
            $s1_co2 = $eval && $eval->series_1_co2_20 !== null ? (float)$eval->series_1_co2_20 : null;
            $s2_co3 = $eval && $eval->series_2_co3_20 !== null ? (float)$eval->series_2_co3_20 : null;
            $s2_co4 = $eval && $eval->series_2_co4_20 !== null ? (float)$eval->series_2_co4_20 : null;

            // Compute total Series 1 (out of 40)
            if ($s1_co1 !== null || $s1_co2 !== null) {
                $s1Raw = min(40.0, ($s1_co1 ?? 0) + ($s1_co2 ?? 0));
            } elseif ($eval && $eval->series_1_40 !== null) {
                $s1Raw = (float)$eval->series_1_40;
                // fallback distribute equally if individual CO was not entered
                $s1_co1 = round(($s1Raw / 2.0) * 2) / 2;
                $s1_co2 = round(($s1Raw / 2.0) * 2) / 2;
            } else {
                $s1Raw = null;
            }

            // Compute total Series 2 (out of 40)
            if ($s2_co3 !== null || $s2_co4 !== null) {
                $s2Raw = min(40.0, ($s2_co3 ?? 0) + ($s2_co4 ?? 0));
            } elseif ($eval && $eval->series_2_40 !== null) {
                $s2Raw = (float)$eval->series_2_40;
                $s2_co3 = round(($s2Raw / 2.0) * 2) / 2;
                $s2_co4 = round(($s2Raw / 2.0) * 2) / 2;
            } else {
                $s2Raw = null;
            }

            $s1_20 = ($s1Raw !== null && !$s1Absent) ? round(($s1Raw / 2.0) * 2) / 2 : 0.0;
            $s2_20 = ($s2Raw !== null && !$s2Absent) ? round(($s2Raw / 2.0) * 2) / 2 : 0.0;

            // Combined Series into 20 Marks: ((S1/2) + (S2/2)) / 2
            if ($s1Raw !== null || $s2Raw !== null) {
                $series20 = round((($s1_20 + $s2_20) / 2.0) * 2) / 2;
            } else {
                $series20 = 0.0;
            }
            if ($series20 > 20.0) $series20 = 20.0;

            // 4. Total CIE / CIA Marks (Max 40)
            // Attendance (5) + Self-Learning (15) + Series (20) = 40 Marks
            $totalCiaMarks = round(($attMarks + $selfLearning15 + $series20) * 2) / 2;
            if ($totalCiaMarks > 40.0) $totalCiaMarks = 40.0;

            // 5. ESE (End Semester Examination - Max 60 Marks or Board Grade)
            $eseGrade = $eval ? $eval->ese_grade : null;
            $eseMark60 = $eval && $eval->ese_mark_60 !== null ? (float)$eval->ese_mark_60 : null;
            $eseAbsent = $eval ? (bool)$eval->ese_absent : false;
            $totalEse = ($eseMark60 !== null && !$eseAbsent) ? $eseMark60 : 0.0;

            $totalCourseMarks = round(($totalCiaMarks + $totalEse) * 2) / 2;

            // Pass Criteria:
            // 1. Min 40% in ESE = 24 / 60
            // 2. Min 40% in Total Combined = 40 / 100
            $isEsePass = ($totalEse >= 24.0 || in_array(strtoupper($eseGrade ?? ''), ['S', 'A', 'B', 'C', 'D', 'E']));
            $isTotalPass = ($totalCourseMarks >= 40.0);
            $isPassed = ($isEsePass && $isTotalPass);

            return [
                'reg_no' => $student->reg_no,
                'sbte_reg_no' => $student->sbte_reg_no ?? $student->reg_no,
                'name' => $student->name,
                'roll_no' => $student->roll_no,
                'raw_att_percentage' => $rawAttPercentage,
                'attendance_override_pct' => $overridePct,
                'att_percentage' => $effectivePct,
                'att_marks' => $attMarks,
                'ca1_15' => $ca1,
                'ca2_15' => $ca2,
                'ca3_15' => $ca3,
                'ca4_15' => $ca4,
                'self_learning_15' => $selfLearning15,
                'series_1_co1_20' => $s1_co1,
                'series_1_co2_20' => $s1_co2,
                'series_1_40' => $s1Raw,
                'series_1_absent' => $s1Absent,
                'series_1_20' => $s1_20,
                'series_2_co3_20' => $s2_co3,
                'series_2_co4_20' => $s2_co4,
                'series_2_40' => $s2Raw,
                'series_2_absent' => $s2Absent,
                'series_2_20' => $s2_20,
                'series_20' => $series20,
                'total_cie_marks' => $totalCiaMarks,
                'ese_grade' => $eseGrade,
                'ese_mark_60' => $eseMark60,
                'ese_absent' => $eseAbsent,
                'total_ese' => $totalEse,
                'total_course_marks' => $totalCourseMarks,
                'is_passed' => $isPassed
            ];
        });

        // Assigned Staff & HOD
        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation', 'staff_profiles.mobile_no')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation', 'mobile_no')
            ->first();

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
        $copoPayload = $drawingCourseFile->parsed_copo ?: [];
        $mappings = $copoPayload['mappings'] ?? [];

        if (empty($mappings)) {
            $mappings = [
                'CO1' => ['PO1'=>'3','PO2'=>'2','PO3'=>'3','PO4'=>'-','PO5'=>'-','PO6'=>'-','PO7'=>'-','PO8'=>'-','PO9'=>'-','PO10'=>'-','PO11'=>'-'],
                'CO2' => ['PO1'=>'3','PO2'=>'3','PO3'=>'2','PO4'=>'-','PO5'=>'-','PO6'=>'-','PO7'=>'-','PO8'=>'-','PO9'=>'-','PO10'=>'-','PO11'=>'-'],
                'CO3' => ['PO1'=>'2','PO2'=>'-','PO3'=>'2','PO4'=>'3','PO5'=>'-','PO6'=>'-','PO7'=>'-','PO8'=>'-','PO9'=>'-','PO10'=>'-','PO11'=>'-'],
                'CO4' => ['PO1'=>'3','PO2'=>'2','PO3'=>'3','PO4'=>'3','PO5'=>'-','PO6'=>'-','PO7'=>'-','PO8'=>'-','PO9'=>'-','PO10'=>'-','PO11'=>'-']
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
            $coSeriesKey = match($coTag) {
                'CO1' => 'series_1_co1_20',
                'CO2' => 'series_1_co2_20',
                'CO3' => 'series_2_co3_20',
                'CO4' => 'series_2_co4_20'
            };

            $hasSpecificCo = $studentResults->contains(function($s) use ($coSeriesKey) {
                return isset($s[$coSeriesKey]) && $s[$coSeriesKey] !== null;
            });

            $attainedCount = $studentResults->filter(function($s) use ($cieThreshold, $coSeriesKey, $hasSpecificCo) {
                if ($hasSpecificCo) {
                    $coScore = (float)($s[$coSeriesKey] ?? 0);
                    $pct = ($coScore / 20.0) * 100.0;
                    return $pct >= $cieThreshold;
                }

                // Fallback to overall academic percentage if specific CO marks not entered yet
                $academicScore = max(0, ($s['total_cie_marks'] ?? 0) - ($s['att_marks'] ?? 0)) + ($s['total_ese'] ?? 0);
                $maxAcademicMarks = 95.0; // 35M academic CIE (15 SL + 20 Series) + 60M ESE
                $pct = ($academicScore / $maxAcademicMarks) * 100;
                return $pct >= $cieThreshold;
            })->count();

            $percentage = ($attainedCount / $totalStudents) * 100;
            $directLevel = \App\Services\AttainmentService::calculateBatchLevel($percentage, $lvl3Val, $lvl2Val, $lvl1Val);
            
            $directStats[$coTag] = [
                'count' => $attainedCount,
                'percentage' => round($percentage, 1),
                'level' => (float)$directLevel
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

        return view('r26_drawing.virtual_classroom_drawing', compact(
            'batchSubject',
            'classroom',
            'students',
            'drawingCourseFile',
            'lessonPlans',
            'studentResults',
            'evaluations',
            'assignedStaff',
            'hod',
            'mappings',
            'directStats',
            'indirectStats',
            'combinedStats',
            'poAttainments',
            'midSemSurvey',
            'exitSurvey',
            'midSemResponses',
            'exitSurveyResponses',
            'cieThreshold',
            'targetStudentPercent',
            'lvl3Val',
            'lvl2Val',
            'lvl1Val'
        ));
    }

    /**
     * Upload & Parse Drawing Syllabus PDF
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
            $path = $file->store('r26_drawing_syllabi', 'public');

            // Execute Python parser
            $pyPath = base_path('app/Services/r26_drawing_syllabus_parser.py');
            $fullPdfPath = storage_path('app/public/' . $path);
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $command = "python " . escapeshellarg($pyPath) . " " . escapeshellarg($fullPdfPath) . " 2>&1";
            } else {
                $command = "PYTHONIOENCODING=utf-8 PYTHONPATH=/home/carmel/.local/lib/python3.14/site-packages:\$PYTHONPATH /usr/bin/python3 " . escapeshellarg($pyPath) . " " . escapeshellarg($fullPdfPath) . " 2>&1";
            }
            $jsonOutput = shell_exec($command);

            $parsedResult = json_decode($jsonOutput, true);
            if (!$parsedResult || ($parsedResult['status'] ?? '') === 'ERROR') {
                $errDetail = $parsedResult['message'] ?? trim($jsonOutput ?: 'No output returned from Python parser.');
                throw new \Exception('Failed to parse Drawing syllabus PDF: ' . $errDetail);
            }

            $data = $parsedResult['data'];

            $drawingCourseFile = R26DrawingCourseFile::updateOrCreate(
                ['batch_subject_id' => $subjectId],
                [
                    'syllabus_pdf_path' => $path,
                    'program' => $data['program'] ?? 'Engineering',
                    'course_title' => $data['course_title'] ?? $batchSubject->subject_name,
                    'course_code' => $data['course_code'] ?? $batchSubject->subject_code,
                    'semester' => $data['semester'] ?? 'I',
                    'type_of_course' => 'Lab',
                    'teaching_scheme' => $data['teaching_scheme'] ?? '0:0:3:0',
                    'contact_hours' => $data['total_hours'] ?? 45,
                    'credits' => $data['credits'] ?? 1.5,
                    'cie_marks' => $data['cie_marks'] ?? 60,
                    'ese_marks' => $data['ese_marks'] ?? 40,
                    'parsed_cos' => $data['cos'] ?? [],
                    'parsed_modules' => $data['modules'] ?? [],
                    'parsed_exercises' => $data['exercises'] ?? [],
                    'parsed_copo' => [
                        'credit' => $data['credits'] ?? 1.5,
                        'l_t_p_r' => $data['teaching_scheme'] ?? '0:0:3:0',
                        'cie_marks' => $data['cie_marks'] ?? 60,
                        'ese_marks' => $data['ese_marks'] ?? 40,
                        'total_hours' => $data['total_hours'] ?? 45,
                        'mappings' => $data['copo_matrix'] ?? []
                    ],
                    'parsed_textbooks' => [
                        'Engineering Graphics with AUTOCAD - P I Varghese',
                        'Engineering Graphics - K. C John',
                        'Engineering Drawing with CAD Applications - N. D. Bhatt'
                    ]
                ]
            );

            // Automatically regenerate Lesson Plan based on parsed syllabus exercises
            $this->generate45HourLabLessonPlan($batchSubject, $drawingCourseFile);

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'Drawing syllabus uploaded and parsed successfully!',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Save Consolidated Evaluation Marks (Debounced Auto-Save & Manual Submit)
     * For R2026 Engineering Graphics / Drawing (Course 1003)
     * Assessment: Attendance (5M) + Self-Learning (15M) + Series Exams (20M) = CIA (40M) + ESE (60M) = Total (100M)
     */
    public function saveConsolidatedMarks(Request $request, $subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.'], 401);
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);

        $request->validate([
            'marks_data' => 'required|array'
        ]);

        $marksData = $request->input('marks_data');

        // Fetch Attendance Records
        $attendanceData = DB::table('student_attendance')
            ->where(function($q) use ($batchSubject) {
                $q->where('subject_code', $batchSubject->subject_code)
                  ->orWhere('subject_code', 'like', '%' . substr($batchSubject->subject_code, -4) . '%');
            })
            ->get()
            ->groupBy('reg_no');

        $updatedRows = [];

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'] ?? null;
            if (!$regNo) continue;

            // Attendance
            $stAtt = $attendanceData->get($regNo, collect());
            $totalAtt = $stAtt->count();
            $present = $stAtt->whereIn('status', ['Present', 'Late'])->count();
            $rawAttPct = $totalAtt > 0 ? round(($present / $totalAtt) * 100, 2) : null;

            $overridePct = isset($row['attendance_override_pct']) && $row['attendance_override_pct'] !== '' && $row['attendance_override_pct'] !== null
                ? (float)$row['attendance_override_pct']
                : null;
            $effectivePct = $overridePct !== null ? $overridePct : $rawAttPct;
            $attMarks = $effectivePct !== null ? R26DrawingEvaluation::calculateAttendanceMarks($effectivePct) : 0.0;

            // Self-Learning Modules 1-4 (Max 15 each)
            $ca1 = isset($row['ca1_15']) && $row['ca1_15'] !== '' && $row['ca1_15'] !== null ? min(15.0, max(0.0, (float)$row['ca1_15'])) : null;
            $ca2 = isset($row['ca2_15']) && $row['ca2_15'] !== '' && $row['ca2_15'] !== null ? min(15.0, max(0.0, (float)$row['ca2_15'])) : null;
            $ca3 = isset($row['ca3_15']) && $row['ca3_15'] !== '' && $row['ca3_15'] !== null ? min(15.0, max(0.0, (float)$row['ca3_15'])) : null;
            $ca4 = isset($row['ca4_15']) && $row['ca4_15'] !== '' && $row['ca4_15'] !== null ? min(15.0, max(0.0, (float)$row['ca4_15'])) : null;

            $caEntered = [];
            if ($ca1 !== null) $caEntered[] = $ca1;
            if ($ca2 !== null) $caEntered[] = $ca2;
            if ($ca3 !== null) $caEntered[] = $ca3;
            if ($ca4 !== null) $caEntered[] = $ca4;

            $selfLearning15 = count($caEntered) > 0 ? round((array_sum($caEntered) / 4.0) * 2) / 2 : 0.0;
            if ($selfLearning15 > 15.0) $selfLearning15 = 15.0;

            // Series 1 & 2 (Series 1: CO1 [20] + CO2 [20] = 40M; Series 2: CO3 [20] + CO4 [20] = 40M)
            $s1Absent = !empty($row['series_1_absent']);
            $s2Absent = !empty($row['series_2_absent']);

            $s1_co1 = isset($row['series_1_co1_20']) && $row['series_1_co1_20'] !== '' && $row['series_1_co1_20'] !== null ? min(20.0, max(0.0, (float)$row['series_1_co1_20'])) : null;
            $s1_co2 = isset($row['series_1_co2_20']) && $row['series_1_co2_20'] !== '' && $row['series_1_co2_20'] !== null ? min(20.0, max(0.0, (float)$row['series_1_co2_20'])) : null;

            if ($s1_co1 !== null || $s1_co2 !== null) {
                $s1_40 = min(40.0, ($s1_co1 ?? 0) + ($s1_co2 ?? 0));
            } elseif (isset($row['series_1_40']) && $row['series_1_40'] !== '' && $row['series_1_40'] !== null) {
                $s1_40 = min(40.0, max(0.0, (float)$row['series_1_40']));
                $s1_co1 = round(($s1_40 / 2.0) * 2) / 2;
                $s1_co2 = round(($s1_40 / 2.0) * 2) / 2;
            } else {
                $s1_40 = null;
            }

            $s2_co3 = isset($row['series_2_co3_20']) && $row['series_2_co3_20'] !== '' && $row['series_2_co3_20'] !== null ? min(20.0, max(0.0, (float)$row['series_2_co3_20'])) : null;
            $s2_co4 = isset($row['series_2_co4_20']) && $row['series_2_co4_20'] !== '' && $row['series_2_co4_20'] !== null ? min(20.0, max(0.0, (float)$row['series_2_co4_20'])) : null;

            if ($s2_co3 !== null || $s2_co4 !== null) {
                $s2_40 = min(40.0, ($s2_co3 ?? 0) + ($s2_co4 ?? 0));
            } elseif (isset($row['series_2_40']) && $row['series_2_40'] !== '' && $row['series_2_40'] !== null) {
                $s2_40 = min(40.0, max(0.0, (float)$row['series_2_40']));
                $s2_co3 = round(($s2_40 / 2.0) * 2) / 2;
                $s2_co4 = round(($s2_40 / 2.0) * 2) / 2;
            } else {
                $s2_40 = null;
            }

            $s1_20 = ($s1_40 !== null && !$s1Absent) ? round(($s1_40 / 2.0) * 2) / 2 : 0.0;
            $s2_20 = ($s2_40 !== null && !$s2Absent) ? round(($s2_40 / 2.0) * 2) / 2 : 0.0;

            if ($s1_40 !== null || $s2_40 !== null) {
                $series20 = round((($s1_20 + $s2_20) / 2.0) * 2) / 2;
            } else {
                $series20 = 0.0;
            }
            if ($series20 > 20.0) $series20 = 20.0;

            // Total CIA (Max 40)
            $totalCia40 = round(($attMarks + $selfLearning15 + $series20) * 2) / 2;
            if ($totalCia40 > 40.0) $totalCia40 = 40.0;

            // ESE (Max 60 or Board Grade)
            $eseGrade = isset($row['ese_grade']) && !empty($row['ese_grade']) ? strtoupper(trim($row['ese_grade'])) : null;
            $eseAbsent = !empty($row['ese_absent']);
            $eseMark60 = isset($row['ese_mark_60']) && $row['ese_mark_60'] !== '' && $row['ese_mark_60'] !== null ? min(60.0, max(0.0, (float)$row['ese_mark_60'])) : null;
            $totalEse = ($eseMark60 !== null && !$eseAbsent) ? $eseMark60 : 0.0;

            $totalMarks100 = round(($totalCia40 + $totalEse) * 2) / 2;

            $record = R26DrawingEvaluation::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'reg_no' => $regNo,
                ],
                [
                    'attendance_pct' => $rawAttPct,
                    'attendance_override_pct' => $overridePct,
                    'attendance_mark_5' => $attMarks,
                    'ca1_15' => $ca1,
                    'ca2_15' => $ca2,
                    'ca3_15' => $ca3,
                    'ca4_15' => $ca4,
                    'self_learning_15' => $selfLearning15,
                    'series_1_40' => $s1_40,
                    'series_1_co1_20' => $s1_co1,
                    'series_1_co2_20' => $s1_co2,
                    'series_1_absent' => $s1Absent,
                    'series_2_40' => $s2_40,
                    'series_2_co3_20' => $s2_co3,
                    'series_2_co4_20' => $s2_co4,
                    'series_2_absent' => $s2Absent,
                    'series_20' => $series20,
                    'total_cia_40' => $totalCia40,
                    'ese_grade' => $eseGrade,
                    'ese_mark_60' => $eseMark60,
                    'ese_absent' => $eseAbsent,
                    'total_marks_100' => $totalMarks100,
                ]
            );

            $updatedRows[$regNo] = [
                'effective_pct' => $effectivePct,
                'att_marks' => $attMarks,
                'self_learning_15' => $selfLearning15,
                'series_1_co1_20' => $s1_co1,
                'series_1_co2_20' => $s1_co2,
                'series_1_40' => $s1_40,
                'series_1_20' => $s1_20,
                'series_2_co3_20' => $s2_co3,
                'series_2_co4_20' => $s2_co4,
                'series_2_40' => $s2_40,
                'series_2_20' => $s2_20,
                'series_20' => $series20,
                'total_cia_40' => $totalCia40,
                'total_marks_100' => $totalMarks100,
            ];
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Consolidated evaluation marks auto-saved successfully!',
            'data' => $updatedRows
        ]);
    }

    /**
     * Save Attainment Settings
     */
    public function saveAttainmentSettings(Request $request, $subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.'], 401);
        }

        $cieThreshold = (float)$request->input('cie_threshold_percent', 50.0);
        $targetStudentPercent = (float)$request->input('target_student_percent', 70.0);
        $lvl3 = (float)$request->input('level3_percent', $targetStudentPercent);
        $lvl2 = (float)$request->input('level2_percent', max(0, $targetStudentPercent - 10));
        $lvl1 = (float)$request->input('level1_percent', max(0, $targetStudentPercent - 20));

        $cf = \App\Models\CourseFile::firstOrCreate(['batch_subject_id' => $subjectId]);
        $settings = is_string($cf->attainment_settings) ? json_decode($cf->attainment_settings, true) : ($cf->attainment_settings ?: []);
        $settings['ese_config'] = [
            'cie_threshold_percent' => $cieThreshold,
            'target_student_percent' => $targetStudentPercent,
            'level3_percent' => $lvl3,
            'level2_percent' => $lvl2,
            'level1_percent' => $lvl1,
        ];

        $cf->attainment_settings = $settings;
        $cf->save();

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Attainment thresholds successfully updated!'
        ]);
    }

    /**
     * Print Official Consolidated CIA Register (40 Marks CIE)
     */
    public function printCiaRegister($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no']);

        $evaluations = R26DrawingEvaluation::where('batch_subject_id', $subjectId)->get()->keyBy('reg_no');

        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        $academicCtx = $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject);

        return view('r26_drawing.cia_register_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'drawingCourseFile',
            'students',
            'evaluations',
            'assignedStaff',
            'hod'
        ), $academicCtx));
    }

    /**
     * Print Official Series Examination Marks Register
     */
    public function printSeriesRegister($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no']);

        $evaluations = R26DrawingEvaluation::where('batch_subject_id', $subjectId)->get()->keyBy('reg_no');

        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        $academicCtx = $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject);

        return view('r26_drawing.series_register_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'drawingCourseFile',
            'students',
            'evaluations',
            'assignedStaff',
            'hod'
        ), $academicCtx));
    }

    /**
     * Save Continuous Practical Evaluation (CE - Max 50 per slot)
     */
    public function saveSlotMarks(Request $request, $subjectId)
    {
        $request->validate([
            'exercise_no' => 'required|string',
            'exercise_title' => 'nullable|string',
            'marks_data' => 'required|array'
        ]);

        $exNo = $request->input('exercise_no');
        $exTitle = $request->input('exercise_title');
        $marksData = $request->input('marks_data');
        $assessorMobile = Session::get('mobileNo');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $p1 = floatval($row['prep_punctuality'] ?? 0);
            $p2 = floatval($row['setup_procedure'] ?? 0);
            $p3 = floatval($row['observation_recording'] ?? 0);
            $p4 = floatval($row['analysis_interpretation'] ?? 0);
            $p5 = floatval($row['viva_voce'] ?? 0);
            $p6 = floatval($row['workmanship_discipline'] ?? 0);
            $total50 = $p1 + $p2 + $p3 + $p4 + $p5 + $p6;

            R26DrawingSlotEvaluation::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'exercise_no' => $exNo,
                    'reg_no' => $regNo
                ],
                [
                    'exercise_title' => $exTitle,
                    'prep_punctuality' => $p1,
                    'setup_procedure' => $p2,
                    'observation_recording' => $p3,
                    'analysis_interpretation' => $p4,
                    'viva_voce' => $p5,
                    'workmanship_discipline' => $p6,
                    'total_score_50' => $total50,
                    'assessor_mobile_no' => $assessorMobile
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Slot evaluation marks saved successfully!']);
    }

    /**
     * Save Practical Tests CA1 & CA2 (Max 40)
     */
    public function savePracticalTestMarks(Request $request, $subjectId)
    {
        $request->validate([
            'test_no' => 'required|string',
            'marks_data' => 'required|array'
        ]);

        $testNo = $request->input('test_no');
        $marksData = $request->input('marks_data');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $w = floatval($row['writeup_procedure'] ?? 0);
            $s = floatval($row['setup_execution'] ?? 0);
            $o = floatval($row['observation_result'] ?? 0);
            $v = floatval($row['viva_voce'] ?? 0);
            $r = floatval($row['record_completion'] ?? 0);
            $total40 = $w + $s + $o + $v + $r;
            $isAbsent = !empty($row['is_absent']);

            R26DrawingPracticalTest::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'test_no' => $testNo,
                    'reg_no' => $regNo
                ],
                [
                    'writeup_procedure' => $w,
                    'setup_execution' => $s,
                    'observation_result' => $o,
                    'viva_voce' => $v,
                    'record_completion' => $r,
                    'total_score_40' => $isAbsent ? 0.00 : $total40,
                    'is_absent' => $isAbsent
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Practical Test marks saved successfully!']);
    }

    /**
     * Save Open-Ended Experiment Marks (OEE - Max 50)
     */
    public function saveOeeMarks(Request $request, $subjectId)
    {
        $request->validate([
            'marks_data' => 'required|array'
        ]);

        $marksData = $request->input('marks_data');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $m1 = floatval($row['originality_relevance'] ?? 0);
            $m2 = floatval($row['objectives_plan'] ?? 0);
            $m3 = floatval($row['execution_recording'] ?? 0);
            $m4 = floatval($row['analysis_presentation'] ?? 0);
            $m5 = floatval($row['teamwork_innovation'] ?? 0);
            $total50 = $m1 + $m2 + $m3 + $m4 + $m5;

            R26DrawingOeeEvaluation::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'reg_no' => $regNo
                ],
                [
                    'originality_relevance' => $m1,
                    'objectives_plan' => $m2,
                    'execution_recording' => $m3,
                    'analysis_presentation' => $m4,
                    'teamwork_innovation' => $m5,
                    'total_score_50' => $total50
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Open-ended experiment marks saved successfully!']);
    }

    /**
     * Save End Semester Exam Marks (ESE - Max 40)
     */
    public function saveEseMarks(Request $request, $subjectId)
    {
        $request->validate([
            'marks_data' => 'required|array'
        ]);

        $marksData = $request->input('marks_data');

        foreach ($marksData as $row) {
            $regNo = $row['reg_no'];
            $pa = floatval($row['part_a_mcq'] ?? 0);
            $pb = floatval($row['part_b_cad'] ?? 0);
            $pc = floatval($row['part_c_viva'] ?? 0);
            $pd = floatval($row['part_d_record'] ?? 0);
            $total40 = $pa + $pb + $pc + $pd;
            $isAbsent = !empty($row['is_absent']);

            R26DrawingEseMark::updateOrCreate(
                [
                    'batch_subject_id' => $subjectId,
                    'reg_no' => $regNo
                ],
                [
                    'part_a_mcq' => $pa,
                    'part_b_cad' => $pb,
                    'part_c_viva' => $pc,
                    'part_d_record' => $pd,
                    'total_ese_40' => $isAbsent ? 0.00 : $total40,
                    'is_absent' => $isAbsent
                ]
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'ESE CAD practical marks saved successfully!']);
    }

    /**
     * API Endpoint to Generate/Regenerate 45-Hour Drawing Lab Lesson Plan
     */
    public function generateLessonPlanApi(Request $request, $subjectId)
    {
        $batchSubject = BatchSubject::findOrFail($subjectId);
        $drawingFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();
        $mode = $request->input('mode', 'single');

        $this->generate45HourLabLessonPlan($batchSubject, $drawingFile, $mode);

        $totalRows = LessonPlan::where('batch_subject_id', $subjectId)->count();
        return response()->json(['status' => 'SUCCESS', 'message' => "Drawing Lab Lesson Plan generated! {$totalRows} entries created (mode: {$mode})."]);
    }

    /**
     * API Endpoint to Bulk Update Drawing Lab Lesson Plan Entries
     */
    public function bulkUpdateLessonPlans(Request $request, $subjectId)
    {
        $plans = $request->input('plans', []);
        $dayNoCounter = 1;
        foreach ($plans as $id => $data) {
            $topic = trim($data['topic_content'] ?? '');
            if (empty($topic)) {
                if (is_numeric($id) && intval($id) > 0) {
                    LessonPlan::where('id', $id)->where('batch_subject_id', $subjectId)->delete();
                }
                continue;
            }

            $actualDate = $data['actual_date'] ?? null;
            $status = $data['status'] ?? 'Pending';
            if ($actualDate && $status === 'Pending') {
                $status = 'Completed';
            }

            $payload = [
                'batch_subject_id' => $subjectId,
                'day_no' => intval($data['day_no'] ?? $dayNoCounter),
                'topic_content' => $topic,
                'co_tag' => $data['co_tag'] ?? ($data['co_id'] ?? 'CO1'),
                'co_id' => $data['co_tag'] ?? ($data['co_id'] ?? 'CO1'),
                'allocated_hours' => intval($data['allocated_hours'] ?? 1),
                'pedagogy' => $data['pedagogy'] ?? 'Drawing Lab Practical (P)',
                'proposed_date' => $data['proposed_date'] ?? null,
                'planned_date' => $data['proposed_date'] ?? null,
                'actual_date' => $actualDate,
                'status' => $status,
            ];

            if (is_numeric($id) && intval($id) > 0) {
                LessonPlan::where('id', $id)->where('batch_subject_id', $subjectId)->update($payload);
            } else {
                LessonPlan::create($payload);
            }
            $dayNoCounter++;
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Drawing Lab Lesson Plan updated successfully!']);
    }

    /**
     * Print View for Drawing Lab Lesson Plan
     */
    public function printLessonPlan($subjectId)
    {
        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)->orderBy('day_no', 'asc')->get();

        $assignedStaffList = $batchSubject->getAssignedFacultyList();
        $facultyNames = $batchSubject->getAssignedFacultyNames();
        $staffMobile = Session::get('mobileNo') ?: Session::get('userId');
        $staff = StaffProfile::where('mobile_no', $staffMobile)->first();

        return view('r26_drawing.lesson_plan_print', array_merge(compact('batchSubject', 'classroom', 'drawingCourseFile', 'lessonPlans', 'staff', 'assignedStaffList', 'facultyNames'), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * Auto Generate 45-Hour Drawing Lab Lesson Plan (including 2 Practical Series Tests & OEE)
     */
    private function generate45HourLabLessonPlan($batchSubject, $drawingFile, $mode = 'single')
    {
        LessonPlan::where('batch_subject_id', $batchSubject->id)->delete();

        $parsedExercises = $drawingFile->parsed_exercises ?? [];
        
        if (empty($parsedExercises)) {
            $parsedExercises = [
                ['title' => 'Drawing Regular Polygons (Pentagon & Hexagon)', 'co_id' => 'CO1', 'hours' => 3],
                ['title' => 'Drawing Conic Sections (Ellipse & Parabola)', 'co_id' => 'CO1', 'hours' => 3],
                ['title' => 'Development of Surfaces (Prism & Cylinder)', 'co_id' => 'CO1', 'hours' => 3],
                ['title' => 'Projections of Points & Lines in Quadrants', 'co_id' => 'CO2', 'hours' => 4],
                ['title' => 'Orthographic Projections & Sectional Views of Objects', 'co_id' => 'CO2', 'hours' => 5],
                ['title' => 'CAD Software Interface & Draw/Modify Commands', 'co_id' => 'CO3', 'hours' => 6],
                ['title' => 'CAD Line Properties, Layers, Text, and Dimensioning', 'co_id' => 'CO3', 'hours' => 6],
                ['title' => 'Developing 2D Orthographic Components in CAD', 'co_id' => 'CO4', 'hours' => 5],
                ['title' => 'Developing Sectional Views & CAD Plotting', 'co_id' => 'CO4', 'hours' => 4],
            ];
        }

        $currentHour = 1;
        // Drawing lab is conducted as a single batch (whole class)
        $batchesToCreate = ['Whole'];

        foreach ($parsedExercises as $ex) {
            $title = $ex['title'] ?? 'Practical Drawing Session';
            $coTag = $ex['co_id'] ?? 'CO1';
            $hrs = intval($ex['hours'] ?? 3);

            for ($h = 1; $h <= $hrs; $h++) {
                // Insert Practical Series Test 1 (CA1) at Hour 19-21 (Week 7)
                if ($currentHour == 19) {
                    for ($ca1H = 1; $ca1H <= 3; $ca1H++) {
                        foreach ($batchesToCreate as $bName) {
                            LessonPlan::create([
                                'batch_subject_id' => $batchSubject->id,
                                'day_no' => $currentHour,
                                'planned_date' => now()->addDays($currentHour)->toDateString(),
                                'proposed_date' => now()->addDays($currentHour)->toDateString(),
                                'topic_content' => "PRACTICAL SERIES TEST 1 (CA1): Manual Descriptive Drawing Exam (Modules I & II - 40 Marks) [Hour {$ca1H}/3]",
                                'slo' => 'Execute manual orthographic and sectional drawing under examination conditions',
                                'co_tag' => 'CO2',
                                'co_id' => 'CO2',
                                'allocated_hours' => 1,
                                'taxonomy' => 'Apply',
                                'mode' => 'P',
                                'pedagogy' => 'Series Test Examination (CA1)',
                                'sub_batch' => $bName,
                                'status' => 'Pending'
                            ]);
                        }
                        $currentHour++;
                    }
                }

                // Insert Open-Ended Experiment (OEE) at Hour 40-42 (Week 14)
                if ($currentHour == 40) {
                    for ($oeeH = 1; $oeeH <= 3; $oeeH++) {
                        foreach ($batchesToCreate as $bName) {
                            LessonPlan::create([
                                'batch_subject_id' => $batchSubject->id,
                                'day_no' => $currentHour,
                                'planned_date' => now()->addDays($currentHour)->toDateString(),
                                'proposed_date' => now()->addDays($currentHour)->toDateString(),
                                'topic_content' => "OPEN-ENDED EXPERIMENT (OEE): CAD Mini-Project Design & Evaluation [Hour {$oeeH}/3]",
                                'slo' => 'Design and evaluate independent engineering drawing component using CAD software',
                                'co_tag' => 'CO3',
                                'co_id' => 'CO3',
                                'allocated_hours' => 1,
                                'taxonomy' => 'Create',
                                'mode' => 'P',
                                'pedagogy' => 'Open-Ended Project (OEE)',
                                'sub_batch' => $bName,
                                'status' => 'Pending'
                            ]);
                        }
                        $currentHour++;
                    }
                }

                // Insert Practical Series Test 2 (CA2) at Hour 43-45 (Week 15)
                if ($currentHour == 43) {
                    for ($ca2H = 1; $ca2H <= 3; $ca2H++) {
                        foreach ($batchesToCreate as $bName) {
                            LessonPlan::create([
                                'batch_subject_id' => $batchSubject->id,
                                'day_no' => $currentHour,
                                'planned_date' => now()->addDays($currentHour)->toDateString(),
                                'proposed_date' => now()->addDays($currentHour)->toDateString(),
                                'topic_content' => "PRACTICAL SERIES TEST 2 (CA2): End-Sem CAD Practical Exam (Modules III & IV - 40 Marks) [Hour {$ca2H}/3]",
                                'slo' => 'Execute 2D CAD drafting and sectional views under timed examination conditions',
                                'co_tag' => 'CO4',
                                'co_id' => 'CO4',
                                'allocated_hours' => 1,
                                'taxonomy' => 'Apply',
                                'mode' => 'P',
                                'pedagogy' => 'Series Test Examination (CA2)',
                                'sub_batch' => $bName,
                                'status' => 'Pending'
                            ]);
                        }
                        $currentHour++;
                    }
                }

                if ($currentHour > 45) break 2;

                foreach ($batchesToCreate as $bName) {
                    LessonPlan::create([
                        'batch_subject_id' => $batchSubject->id,
                        'day_no' => $currentHour,
                        'planned_date' => now()->addDays($currentHour)->toDateString(),
                        'proposed_date' => now()->addDays($currentHour)->toDateString(),
                        'topic_content' => $title . " (Hour {$h}/{$hrs})",
                        'slo' => "Demonstrate drafting accuracy for " . $title,
                        'co_tag' => $coTag,
                        'co_id' => $coTag,
                        'allocated_hours' => 1,
                        'taxonomy' => (str_contains(strtolower($title), 'cad') ? 'Apply' : 'Understand'),
                        'mode' => 'P',
                        'pedagogy' => 'Drawing Lab Practical (P)',
                        'sub_batch' => $bName,
                        'status' => 'Pending'
                    ]);
                }

                $currentHour++;
            }
        }

        // Fill any remaining hours up to exactly 45 hours
        while ($currentHour <= 45) {
            if ($currentHour == 19 || $currentHour == 20 || $currentHour == 21) {
                $ca1H = $currentHour - 18;
                $topic = "PRACTICAL SERIES TEST 1 (CA1): Manual Descriptive Drawing Exam (Modules I & II - 40 Marks) [Hour {$ca1H}/3]";
                $coTag = 'CO2';
                $pedagogy = 'Series Test Examination (CA1)';
            } elseif ($currentHour == 40 || $currentHour == 41 || $currentHour == 42) {
                $oeeH = $currentHour - 39;
                $topic = "OPEN-ENDED EXPERIMENT (OEE): CAD Mini-Project Design & Evaluation [Hour {$oeeH}/3]";
                $coTag = 'CO3';
                $pedagogy = 'Open-Ended Project (OEE)';
            } elseif ($currentHour == 43 || $currentHour == 44 || $currentHour == 45) {
                $ca2H = $currentHour - 42;
                $topic = "PRACTICAL SERIES TEST 2 (CA2): End-Sem CAD Practical Exam (Modules III & IV - 40 Marks) [Hour {$ca2H}/3]";
                $coTag = 'CO4';
                $pedagogy = 'Series Test Examination (CA2)';
            } else {
                $topic = "CAD Drawing Revision & Portfolio Finalization (Hour " . ($currentHour) . ")";
                $coTag = 'CO4';
                $pedagogy = 'Drawing Lab Revision (P)';
            }

            foreach ($batchesToCreate as $bName) {
                LessonPlan::create([
                    'batch_subject_id' => $batchSubject->id,
                    'day_no' => $currentHour,
                    'planned_date' => now()->addDays($currentHour)->toDateString(),
                    'proposed_date' => now()->addDays($currentHour)->toDateString(),
                    'topic_content' => $topic,
                    'slo' => 'Drafting precision and review',
                    'co_tag' => $coTag,
                    'co_id' => $coTag,
                    'allocated_hours' => 1,
                    'taxonomy' => 'Apply',
                    'mode' => 'P',
                    'pedagogy' => $pedagogy,
                    'sub_batch' => $bName,
                    'status' => 'Pending'
                ]);
            }

            $currentHour++;
        }
    }

    /**
     * Default Model Questions with Choice Options (Modules I & II for Series 1, Modules III & IV for Series 2)
     */
    public function getDefaultSeriesQuestions($testNo = 1)
    {
        if ($testNo == 1) {
            return [
                'test_title' => 'FIRST INTERNAL EXAMINATION (MANUAL DRAWING)',
                'modules_covered' => 'Module I (Geometrical Constructions & Conics) & Module II (Orthographic Projections)',
                'duration' => '2 Hours',
                'max_marks' => 40,
                'co_tags' => 'CO1 & CO2',
                'instructions' => 'Answer ALL questions in PART A (5 Marks). Answer ALL questions in PART B (35 Marks). Show all construction lines clearly.',
                'parts' => [
                    [
                        'part_name' => 'PART A',
                        'part_instructions' => 'Answer all 5 questions (1 Mark each — Total 5 Marks)',
                        'total_marks' => 5,
                        'questions' => [
                            [
                                'q_no' => 'Q1', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 1,
                                'option_a' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'State the ratio of eccentricity (e) for an Ellipse.', 'marks' => 1, 'scheme' => 'Correct ratio (e < 1): 1 Mark', 'answer_key' => 'e < 1']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'State the ratio of eccentricity (e) for an Ellipse.', 'marks' => 1, 'scheme' => 'Correct ratio (e < 1): 1 Mark', 'answer_key' => 'e < 1']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q2', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 1,
                                'option_a' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'Name the polygon having 6 equal sides.', 'marks' => 1, 'scheme' => 'Correct name: 1 Mark', 'answer_key' => 'Regular Hexagon']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'Name the polygon having 6 equal sides.', 'marks' => 1, 'scheme' => 'Correct name: 1 Mark', 'answer_key' => 'Regular Hexagon']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q3', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 1,
                                'option_a' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'What is the interior angle of a regular Pentagon?', 'marks' => 1, 'scheme' => 'Correct angle (108°): 1 Mark', 'answer_key' => '108°']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'What is the interior angle of a regular Pentagon?', 'marks' => 1, 'scheme' => 'Correct angle (108°): 1 Mark', 'answer_key' => '108°']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q4', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 1,
                                'option_a' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'Define Development of Surfaces.', 'marks' => 1, 'scheme' => 'Correct definition: 1 Mark', 'answer_key' => 'Unfolding 3D surface into 2D plane.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'Define Development of Surfaces.', 'marks' => 1, 'scheme' => 'Correct definition: 1 Mark', 'answer_key' => 'Unfolding 3D surface into 2D plane.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q5', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 1,
                                'option_a' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'What type of conic curve is generated when eccentricity e = 1?', 'marks' => 1, 'scheme' => 'Correct curve name: 1 Mark', 'answer_key' => 'Parabola']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Compulsory Question',
                                    'sub_questions' => [
                                        ['sub_no' => '(a)', 'text' => 'What type of conic curve is generated when eccentricity e = 1?', 'marks' => 1, 'scheme' => 'Correct curve name: 1 Mark', 'answer_key' => 'Parabola']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'part_name' => 'PART B',
                        'part_instructions' => 'Answer drawing problems (5 Questions × 7 Marks = Total 35 Marks)',
                        'total_marks' => 35,
                        'questions' => [
                            [
                                'q_no' => 'Q6', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: Regular Hexagon Construction',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Construct a regular Hexagon of side 40 mm using universal circle method.', 'marks' => 7, 'scheme' => 'Circle setup: 3M | Hexagon: 4M', 'answer_key' => 'Universal circle method step-by-step.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Concentric Circle Ellipse',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw an Ellipse with major axis = 100 mm and minor axis = 60 mm by Concentric Circles Method.', 'marks' => 7, 'scheme' => 'Concentric circles: 3M | Ellipse curve: 4M', 'answer_key' => 'Concentric circles method.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q7', 'module' => 'Module 1', 'co' => 'CO1', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: Parabola Construction',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw a Parabola with focus 50 mm from directrix (e = 1).', 'marks' => 7, 'scheme' => 'Directrix: 3M | Curve: 4M', 'answer_key' => 'Eccentricity method.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Surface Development',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw the stretch-out development of a truncated square prism of base 30 mm, height 60 mm.', 'marks' => 7, 'scheme' => 'Elevation: 3M | Stretch-out: 4M', 'answer_key' => 'Stretch-out development.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q8', 'module' => 'Module 2', 'co' => 'CO2', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: Line Inclined to HP',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'A line AB 70 mm long has end A 15 mm above HP and 20 mm in front of VP. Line is inclined at 30° to HP and parallel to VP. Draw Front & Top View.', 'marks' => 7, 'scheme' => 'XY & Point A: 2M | FV at 30°: 3M | TV: 2M', 'answer_key' => 'Front view a’b’ at 30°, Top view ab horizontal.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Line Inclined to VP',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'A line CD 80 mm long has end C 20 mm above HP and 25 mm in front of VP. Line is inclined at 45° to VP and parallel to HP. Draw its projections.', 'marks' => 7, 'scheme' => 'XY & Point C: 2M | TV at 45°: 3M | FV: 2M', 'answer_key' => 'Top view cd at 45°, Front view c’d’ horizontal.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q9', 'module' => 'Module 2', 'co' => 'CO2', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: Step Block Orthographic',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw 1st Angle Orthographic Projections (Front View & Top View) of a rectangular step block (Base 60x40 mm, Height 30 mm).', 'marks' => 7, 'scheme' => 'FV step profile: 4M | TV: 3M', 'answer_key' => 'First angle projections.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: L-Bracket Orthographic',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw 1st Angle Orthographic Projections (Front View & Side View) of an L-bracket component (60x60x15 mm thick).', 'marks' => 7, 'scheme' => 'FV: 4M | Side View: 3M', 'answer_key' => 'L-bracket orthographic views.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q10', 'module' => 'Module 2', 'co' => 'CO2', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: Sectional View of Cylinder',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw the Sectional Front View of a vertical cylinder (Dia 50 mm, Height 70 mm) cut by a horizontal section plane at mid-height.', 'marks' => 7, 'scheme' => 'Cylinder elevation: 3M | Section hatching: 4M', 'answer_key' => 'Sectional elevation with 45° hatch lines.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Sectional View of Cone',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draw the Sectional Top View of a vertical cone (Base Dia 60 mm, Axis 75 mm) cut by a section plane parallel to HP.', 'marks' => 7, 'scheme' => 'Cone elevation & plane: 3M | Sectional TV: 4M', 'answer_key' => 'Concentric circle section in TV.']
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        } else {
            return [
                'test_title' => 'SECOND INTERNAL EXAMINATION (CAD 2D DRAFTING & PLOTTING)',
                'modules_covered' => 'Module III (CAD Commands & Layering) & Module IV (CAD 2D Component Drafting & Sectional Plotting)',
                'duration' => '2 Hours',
                'max_marks' => 40,
                'co_tags' => 'CO3 & CO4',
                'instructions' => 'Answer ALL questions in PART A (14 Marks). Answer ALL questions in PART B (26 Marks). Use CAD software for drafting.',
                'parts' => [
                    [
                        'part_name' => 'PART A',
                        'part_instructions' => 'Answer questions from Module 3 (2 Questions × 7 Marks = Total 14 Marks)',
                        'total_marks' => 14,
                        'questions' => [
                            [
                                'q_no' => 'Q1', 'module' => 'Module 3', 'co' => 'CO3', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: CAD Setup & Layering',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Set up CAD environment: Units (mm), Limits (0,0 to 297,210). Create layers OUTLINE, CENTER, HIDDEN, DIM with colors.', 'marks' => 7, 'scheme' => 'Units & Limits: 3M | Layers & Colors: 4M', 'answer_key' => 'UNITS, LIMITS, LAYER commands.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: A4 Title Block Creation',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Create a standard A4 Title Block in CAD containing College Name, Reg No, Date, and Scale (1:1).', 'marks' => 7, 'scheme' => 'Title block geometry: 4M | Text: 3M', 'answer_key' => 'RECTANG, OFFSET, MTEXT commands.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q2', 'module' => 'Module 3', 'co' => 'CO3', 'total_marks' => 7,
                                'option_a' => [
                                    'title' => 'Option A: CAD Coordinate Systems',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Explain Absolute, Relative Rectangular, and Relative Polar coordinate entries in CAD with command syntax for a 50x30 rectangle.', 'marks' => 7, 'scheme' => 'Absolute: 2M | Relative Rect: 2M | Polar: 3M', 'answer_key' => 'Absolute, @X,Y, @R<Theta syntax.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Dimension Style Configuration',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Configure custom dimension style ISO-25 in CAD setting Text Height 3.5mm, Arrowhead 2.5mm, and Extension Line Offset 1.5mm.', 'marks' => 7, 'scheme' => 'DIMSTYLE manager: 3M | Text & Arrows: 4M', 'answer_key' => 'DIMSTYLE configuration steps.']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'part_name' => 'PART B',
                        'part_instructions' => 'Answer questions from Module 4 (2 Questions × 13 Marks = Total 26 Marks)',
                        'total_marks' => 26,
                        'questions' => [
                            [
                                'q_no' => 'Q3', 'module' => 'Module 4', 'co' => 'CO4', 'total_marks' => 13,
                                'option_a' => [
                                    'title' => 'Option A: Sectional Flanged Shaft Drafting',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draft 2D Sectional Front View of a Flanged Shaft Component in CAD with HATCH (ANSI31) and complete dimensioning.', 'marks' => 13, 'scheme' => 'Shaft Geometry: 6M | Hatching: 4M | Dimensions: 3M', 'answer_key' => 'LINE, MIRROR, HATCH, DIM.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Stepped Pulley Component Drafting',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draft 2D Front View and Top View of a Stepped Pulley with Keyway in CAD. Draw hidden lines on HIDDEN layer.', 'marks' => 13, 'scheme' => 'Pulley & Keyway: 6M | Hidden Layer: 4M | Dimensions: 3M', 'answer_key' => 'CIRCLE, RECTANG, HIDDEN layer.']
                                    ]
                                ]
                            ],
                            [
                                'q_no' => 'Q4', 'module' => 'Module 4', 'co' => 'CO4', 'total_marks' => 13,
                                'option_a' => [
                                    'title' => 'Option A: CAD Plotting to A4 PDF',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Plot a completed CAD drawing component to A4 PDF format (DWG to PDF.pc3, Window selection, Scale 1:1, Center Plot).', 'marks' => 13, 'scheme' => 'Plot setup: 5M | Window & Scale: 5M | PDF Output: 3M', 'answer_key' => 'PLOT -> DWG to PDF.pc3 -> A4 -> Window.']
                                    ]
                                ],
                                'option_b' => [
                                    'title' => 'Option B: Orthographic Component Assembly in CAD',
                                    'sub_questions' => [
                                        ['sub_no' => '(i)', 'text' => 'Draft 2D Orthographic Front View and Top View of a Coupler Assembly component in CAD with complete dimensioning.', 'marks' => 13, 'scheme' => 'Assembly Geometry: 6M | View Alignment: 4M | Dimensions: 3M', 'answer_key' => 'Coupler orthographic drafting.']
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ];
        }
    }

    /**
     * API: Get Question Bank JSON for Series Test 1 or 2
     */
    public function getSeriesQpApi($subjectId, $testNo = 1)
    {
        $cf = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();
        $stored = $cf ? ($cf->series_test_qps ?? []) : [];
        $key = 'test_' . $testNo;

        if (isset($stored[$key]) && !empty($stored[$key])) {
            return response()->json([
                'status' => 'SUCCESS',
                'data' => $stored[$key]
            ]);
        }

        $default = $this->getDefaultSeriesQuestions($testNo);
        return response()->json([
            'status' => 'SUCCESS',
            'data' => $default
        ]);
    }

    /**
     * API: Save Customized Question Bank & QP into Database
     */
    public function saveSeriesQpApi(Request $request, $subjectId)
    {
        $testNo = $request->input('test_no', 1);
        $payload = $request->input('payload');

        $cf = R26DrawingCourseFile::firstOrCreate(
            ['batch_subject_id' => $subjectId],
            [
                'course_title' => 'Engineering Drawing with CAD',
                'course_code' => '1004',
                'cie_marks' => 60,
                'ese_marks' => 40
            ]
        );

        $stored = $cf->series_test_qps ?: [];
        $key = 'test_' . $testNo;
        $stored[$key] = $payload;

        $cf->series_test_qps = $stored;
        $cf->save();

        return response()->json([
            'status' => 'SUCCESS',
            'message' => "Series Test {$testNo} Question Bank & QP successfully saved!"
        ]);
    }

    /**
     * Print View for Drawing Lab Series Examination (QP, Valuation Scheme, or Answer Key)
     */
    public function printSeriesTestQP(Request $request, $subjectId, $testNo = 1)
    {
        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();

        $staffMobile = Session::get('mobileNo') ?: Session::get('userId');
        $staff = StaffProfile::where('mobile_no', $staffMobile)->first();

        $docType = strtolower($request->query('doc_type', 'qp'));

        $stored = $drawingCourseFile ? ($drawingCourseFile->series_test_qps ?? []) : [];
        $key = 'test_' . $testNo;

        if (isset($stored[$key]) && !empty($stored[$key])) {
            $qpData = $stored[$key];
        } else {
            $qpData = $this->getDefaultSeriesQuestions($testNo);
        }

        return view('r26_drawing.series_test_qp_print', array_merge(compact(
            'batchSubject', 'classroom', 'drawingCourseFile', 'staff', 'testNo', 'docType', 'qpData'
        ), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * Print Subject-Wise Attendance Log & CIA Attendance Report for R26 Drawing Lab
     */
    public function printAttendanceReport($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        if (!$classroom) {
            $classroom = \App\Models\R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        }

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no']);

        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();

        // Fetch 15-Slot Drawing Lab Lesson Plans
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
            ->orderBy('day_no', 'asc')
            ->get(['id', 'day_no', 'proposed_date', 'actual_date', 'topic_content', 'co_id', 'pedagogy', 'status']);

        // Fetch Attendance Records
        $allAttendance = DB::table('student_attendance')
            ->where('subject_code', $batchSubject->subject_code)
            ->get();

        $attByPlan = $allAttendance->groupBy('lesson_plan_id');

        // Build Attendance Matrix & Totals per Student
        $attendanceMatrix = [];
        $attendanceTotals = [];

        foreach ($students as $st) {
            $attendanceMatrix[$st->reg_no] = [];
            $attendanceTotals[$st->reg_no] = [
                'present' => 0,
                'total' => 0,
                'percentage' => 100.0,
                'cia_marks' => 5
            ];
        }

        foreach ($lessonPlans as $plan) {
            $planAtt = $attByPlan->get($plan->id, collect());
            $planAttByReg = $planAtt->keyBy('reg_no');

            foreach ($students as $st) {
                $rec = $planAttByReg->get($st->reg_no);
                $status = $rec ? $rec->status : null;
                $attendanceMatrix[$st->reg_no][$plan->id] = $status;

                if ($status !== null) {
                    $attendanceTotals[$st->reg_no]['total']++;
                    if (in_array($status, ['Present', 'Late'])) {
                        $attendanceTotals[$st->reg_no]['present']++;
                    }
                }
            }
        }

        // Compute Percentages & CIA Attendance Marks
        foreach ($students as $st) {
            $rNo = $st->reg_no;
            $tot = $attendanceTotals[$rNo]['total'];
            $pres = $attendanceTotals[$rNo]['present'];

            if ($tot > 0) {
                $pct = round(($pres / $tot) * 100, 1);
                $attendanceTotals[$rNo]['percentage'] = $pct;

                if ($pct >= 90) { $am = 5; }
                elseif ($pct >= 80) { $am = 4; }
                elseif ($pct >= 75) { $am = 3; }
                elseif ($pct >= 70) { $am = 2; }
                elseif ($pct >= 60) { $am = 1; }
                else { $am = 0; }

                $attendanceTotals[$rNo]['cia_marks'] = $am;
            } else {
                $attendanceTotals[$rNo]['percentage'] = null;
                $attendanceTotals[$rNo]['cia_marks'] = 0;
            }
        }

        // Assigned Staff & HOD
        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        return view('r26_drawing.attendance_report_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'students',
            'drawingCourseFile',
            'lessonPlans',
            'attendanceMatrix',
            'attendanceTotals',
            'assignedStaff',
            'hod'
        ), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * Print Consolidated Single-Page A4 Sheet Attendance Report for R26 Drawing Lab
     */
    public function printConsolidatedAttendanceReport($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        if (!$classroom) {
            $classroom = \App\Models\R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();
        }

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no']);

        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();

        // Fetch Lesson Plans & Attendance Records
        $lessonPlans = LessonPlan::where('batch_subject_id', $subjectId)
            ->orderBy('day_no', 'asc')
            ->get(['id', 'day_no', 'proposed_date', 'actual_date']);

        $allAttendance = DB::table('student_attendance')
            ->where('subject_code', $batchSubject->subject_code)
            ->get();

        $attByPlan = $allAttendance->groupBy('lesson_plan_id');

        $attendanceTotals = [];
        foreach ($students as $st) {
            $attendanceTotals[$st->reg_no] = [
                'present' => 0,
                'total' => 0,
                'percentage' => 100.0,
                'cia_marks' => 5
            ];
        }

        foreach ($lessonPlans as $plan) {
            $planAtt = $attByPlan->get($plan->id, collect());
            $planAttByReg = $planAtt->keyBy('reg_no');

            foreach ($students as $st) {
                $rec = $planAttByReg->get($st->reg_no);
                $status = $rec ? $rec->status : null;

                if ($status !== null) {
                    $attendanceTotals[$st->reg_no]['total']++;
                    if (in_array($status, ['Present', 'Late'])) {
                        $attendanceTotals[$st->reg_no]['present']++;
                    }
                }
            }
        }

        foreach ($students as $st) {
            $rNo = $st->reg_no;
            $tot = $attendanceTotals[$rNo]['total'];
            $pres = $attendanceTotals[$rNo]['present'];

            if ($tot > 0) {
                $pct = round(($pres / $tot) * 100, 1);
                $attendanceTotals[$rNo]['percentage'] = $pct;

                if ($pct >= 90) { $am = 5; }
                elseif ($pct >= 80) { $am = 4; }
                elseif ($pct >= 75) { $am = 3; }
                elseif ($pct >= 70) { $am = 2; }
                elseif ($pct >= 60) { $am = 1; }
                else { $am = 0; }

                $attendanceTotals[$rNo]['cia_marks'] = $am;
            } else {
                $attendanceTotals[$rNo]['percentage'] = null;
                $attendanceTotals[$rNo]['cia_marks'] = 0;
            }
        }

        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        return view('r26_drawing.attendance_consolidated_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'students',
            'drawingCourseFile',
            'lessonPlans',
            'attendanceTotals',
            'assignedStaff',
            'hod'
        ), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * API to add a new drawing exercise / CAD sheet to R26DrawingCourseFile
     */
    public function addExerciseApi(Request $request, $subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized'], 401);
        }

        $title = trim($request->input('title', ''));
        $module = trim($request->input('module', 'Module I'));
        $coId = trim($request->input('co_id', 'CO1'));
        $hours = (float)$request->input('hours', 3.0);

        if (empty($title)) {
            return response()->json(['status' => 'ERROR', 'message' => 'Exercise title is required.']);
        }

        $cf = R26DrawingCourseFile::firstOrCreate(
            ['batch_subject_id' => $subjectId],
            [
                'parsed_exercises' => []
            ]
        );

        $exercises = $cf->parsed_exercises ?? [];
        $nextNo = 'EXE-' . str_pad(count($exercises) + 1, 2, '0', STR_PAD_LEFT);

        $newEx = [
            'exercise_no' => $nextNo,
            'module' => $module,
            'title' => "Drawing Sheet " . (count($exercises) + 1) . " - " . $title,
            'co_id' => $coId,
            'hours' => $hours
        ];

        $exercises[] = $newEx;
        $cf->parsed_exercises = $exercises;
        $cf->save();

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'New drawing exercise added successfully!',
            'new_exercise' => $newEx,
            'exercises' => $exercises
        ]);
    }

    /**
     * Print Official Drawing Hall List of Exercises Report
     */
    public function printExerciseList($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? \App\Models\R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();

        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();
        $exercises = $drawingCourseFile->parsed_exercises ?? [];

        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        return view('r26_drawing.exercises_list_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'drawingCourseFile',
            'exercises',
            'assignedStaff',
            'hod'
        ), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * Print Consolidated Student Continuous Evaluation (CE) Report
     */
    public function printCeConsolidatedReport($subjectId)
    {
        $userId = Session::get('userId');
        if (!$userId) {
            return redirect('/')->with('error', 'Please log in to continue.');
        }

        $batchSubject = BatchSubject::findOrFail($subjectId);
        $classroom = ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first()
            ?? \App\Models\R26ClassManagement::where('classroom_id', $batchSubject->classroom_id)->first();

        $students = Student::getClassroomStudentsQuery($batchSubject->classroom_id, (int)$batchSubject->semester)
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC')
            ->get(['reg_no', 'name', 'sbte_reg_no', 'roll_no']);

        $drawingCourseFile = R26DrawingCourseFile::where('batch_subject_id', $subjectId)->first();
        $exercises = $drawingCourseFile->parsed_exercises ?? [];

        // Fetch all Slot Evals for this subject
        $slotEvals = R26DrawingSlotEvaluation::where('batch_subject_id', $subjectId)
            ->get()
            ->groupBy('reg_no');

        // Build CE Summary per Student
        $studentCeData = [];
        foreach ($students as $st) {
            $stEvals = $slotEvals->get($st->reg_no, collect());
            $exScores = [];
            $totalScoredSum = 0;
            $exCount = 0;

            foreach ($exercises as $ex) {
                $exNo = $ex['exercise_no'];
                $evalRec = $stEvals->firstWhere('exercise_no', $exNo);

                if ($evalRec) {
                    $tot = floatval($evalRec->total_score_50 ?? 0);
                    $exScores[$exNo] = $tot;
                    $totalScoredSum += $tot;
                    $exCount++;
                } else {
                    $exScores[$exNo] = null;
                }
            }

            $avg50 = $exCount > 0 ? round($totalScoredSum / $exCount, 2) : 0;
            $cie30 = round(($avg50 / 50) * 30, 2);

            $studentCeData[] = [
                'roll_no' => $st->roll_no,
                'reg_no' => $st->reg_no,
                'name' => $st->name,
                'ex_scores' => $exScores,
                'avg_50' => $avg50,
                'cie_30' => $cie30,
                'eval_count' => $exCount
            ];
        }

        $assignedStaff = DB::table('subject_staff_assignments')
            ->join('staff_profiles', 'subject_staff_assignments.staff_mobile_no', '=', 'staff_profiles.mobile_no')
            ->where('subject_staff_assignments.batch_subject_id', $subjectId)
            ->select('staff_profiles.name', 'staff_profiles.designation')
            ->get();

        $deptCode = $classroom->department ?? $classroom->branch ?? '';
        $hod = DB::table('staff_profiles')
            ->where(function($q) use ($deptCode) {
                if ($deptCode) {
                    $q->where('branch', $deptCode);
                }
            })
            ->where('designation', 'HOD')
            ->select('name', 'designation')
            ->first();

        return view('r26_drawing.ce_consolidated_print', array_merge(compact(
            'batchSubject',
            'classroom',
            'drawingCourseFile',
            'exercises',
            'studentCeData',
            'assignedStaff',
            'hod'
        ), $this->resolveDepartmentAndAcademicContext($classroom, $batchSubject)));
    }

    /**
     * Resolve Department Full Name, Semester, Assessment Year, and Report Date for Drawing Hall Reports
     */
    private function resolveDepartmentAndAcademicContext($classroom, $batchSubject)
    {
        $deptCode = $classroom->department ?? $classroom->branch ?? $batchSubject->branch ?? '';
        $deptName = function_exists('getFullBranchName') ? getFullBranchName($deptCode) : ($deptCode ?: 'Civil Engineering');
        
        // Ensure Department Full Name format: e.g. "DEPARTMENT OF CIVIL ENGINEERING"
        $upperDept = strtoupper(trim($deptName));
        if (!str_starts_with($upperDept, 'DEPARTMENT OF')) {
            $departmentFullName = 'DEPARTMENT OF ' . $upperDept;
        } else {
            $departmentFullName = $upperDept;
        }

        $semester = $classroom->current_semester ?? $batchSubject->semester ?? 1;
        if (is_string($semester)) {
            $semNum = preg_replace('/[^0-9]/', '', $semester);
            $semesterNum = $semNum ? (int)$semNum : 1;
        } else {
            $semesterNum = (int)$semester;
        }

        $batchYear = (int)($classroom->batch_year ?? 2026);
        $semOffset = (int)floor(($semesterNum - 1) / 2);
        $assessStart = $batchYear + $semOffset;
        $assessmentYear = $assessStart . ' - ' . ($assessStart + 1);

        $reportDate = date('d-m-Y');

        return [
            'departmentName' => $deptName,
            'departmentFullName' => $departmentFullName,
            'semester' => $semesterNum,
            'assessmentYear' => $assessmentYear,
            'reportDate' => $reportDate,
            'batchYear' => $batchYear,
        ];
    }
}

