<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\OeCourse;
use App\Models\OeRegistration;
use App\Models\OeSetting;
use App\Models\OeVirtualClassroom;
use App\Models\StaffProfile;
use App\Models\Student;

class OpenElectiveHodController extends Controller
{
    /**
     * HOD Departmental Open Elective Desk.
     * Allows HOD to configure course code, title, capacity, syllabus PDF, COs, and assigned faculty.
     */
    public function index(Request $request)
    {
        $role = Session::get('userRole');
        $branch = Session::get('userBranch');

        if (!in_array($role, ['HOD', 'Super_Admin', 'Principal', 'Admin'])) {
            return redirect('/')->with('error', 'Unauthorized. HOD or Executive login required.');
        }

        $settings = OeSetting::getActiveSettings();

        // Target branch (Admins can toggle branch, HOD defaults to own branch)
        $targetBranch = strtoupper(trim($request->input('branch', $branch)));
        
        $course = OeCourse::firstOrNew([
            'offering_branch' => $targetBranch,
            'academic_year' => '2026-2027',
            'semester' => 6,
        ]);

        if (!$course->exists) {
            $course->max_capacity = 60;
            $course->is_active = true;
        }

        $enrolledStudents = collect();
        $branchStats = [];

        if ($course->exists) {
            $enrolledStudents = OeVirtualClassroom::where('oe_course_id', $course->id)
                ->orderBy('parent_branch', 'ASC')
                ->orderBy('sbte_reg_no', 'ASC')
                ->get();

            $branchStats = $enrolledStudents->groupBy('parent_branch')->map->count()->toArray();
        }

        // Home department lecturers only for the dropdown
        $departmentFaculty = StaffProfile::where('branch', $targetBranch)
            ->where(function ($q) {
                $q->where('account_status', 'Approved')
                  ->orWhere('account_status', 'active')
                  ->orWhereNull('account_status');
            })
            ->whereNotIn('designation', ['Super_Admin'])
            ->orderBy('name', 'ASC')
            ->get();

        // Home department S5/S6 students with OE registration & internship exemption status
        $branchStudentsRaw = Student::where('branch', $targetBranch)
            ->where('semester', 5)
            ->where('status', 'Approved')
            ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, UPPER(name) ASC')
            ->get();

        $branchRegs = OeRegistration::with('allottedCourse')
            ->whereIn('student_adm_no', $branchStudentsRaw->pluck('adm_no')->filter()->all())
            ->get()
            ->keyBy('student_adm_no');

        $branchStudents = $branchStudentsRaw->map(function ($st) use ($branchRegs) {
            $reg = $branchRegs->get($st->adm_no);
            $st->oe_reg = $reg;
            $st->is_internship_exempt = $reg ? (bool)$reg->is_internship_exempt : false;
            return $st;
        });

        return view('open_elective.hod_index', compact(
            'settings',
            'course',
            'enrolledStudents',
            'branchStats',
            'departmentFaculty',
            'targetBranch',
            'branchStudents'
        ));
    }

    /**
     * HOD sets up or updates their department's Open Elective course offering.
     */
    public function saveCourseOffering(Request $request)
    {
        $role = Session::get('userRole');
        $branch = Session::get('userBranch');

        if (!in_array($role, ['HOD', 'Super_Admin', 'Principal', 'Admin'])) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'offering_branch' => 'required|string|max:10',
            'course_code' => 'required|string|max:20',
            'course_title' => 'required|string|max:150',
            'max_capacity' => 'nullable|integer|min:10|max:120',
            'syllabus_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
        ]);

        $targetBranch = strtoupper(trim($request->input('offering_branch')));

        if ($role === 'HOD' && $targetBranch !== strtoupper(trim($branch))) {
            return response()->json(['status' => 'ERROR', 'message' => 'You can only configure courses for your own department.'], 403);
        }

        $course = OeCourse::firstOrNew([
            'offering_branch' => $targetBranch,
            'academic_year' => '2026-2027',
            'semester' => 6,
        ]);

        $course->course_code = strtoupper(trim($request->input('course_code')));
        $course->course_title = trim($request->input('course_title'));
        $course->course_description = $request->input('course_description');
        $course->course_outcomes = $request->input('course_outcomes');
        $course->max_capacity = (int)($request->input('max_capacity', 60)) ?: 60;
        $course->is_active = true;
        $course->is_hod_submitted = true;

        // Handle Faculty Assignment
        $facultyStaffId = $request->input('faculty_staff_id');
        if (!empty($facultyStaffId)) {
            $faculty = StaffProfile::where('mobile_no', $facultyStaffId)
                ->orWhere('id', $facultyStaffId)
                ->first();

            if ($faculty) {
                $course->faculty_staff_id = $faculty->mobile_no ?? $faculty->id;
                $course->faculty_name = $faculty->name;
                $course->faculty_phone = $faculty->mobile_no ?? '';
            }
        }

        // Handle Syllabus PDF Upload
        if ($request->hasFile('syllabus_pdf')) {
            $file = $request->file('syllabus_pdf');
            $uploadDir = public_path('uploads/open_elective');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $fileName = 'syllabus_' . $targetBranch . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $course->syllabus_pdf_path = '/uploads/open_elective/' . $fileName;
        }

        $course->save();

        return response()->json([
            'status' => 'SUCCESS',
            'message' => "Department {$targetBranch} Open Elective course '{$course->course_title}' saved and submitted to Principal/Admin desk.",
            'course' => $course,
        ]);
    }

    /**
     * Assign Faculty in Charge for this department's Open Elective course.
     */
    public function assignFaculty(Request $request)
    {
        $role = Session::get('userRole');
        $branch = Session::get('userBranch');

        if (!in_array($role, ['HOD', 'Super_Admin', 'Principal', 'Admin'])) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'course_id' => 'required|integer|exists:oe_courses,id',
            'faculty_staff_id' => 'required|string',
        ]);

        $course = OeCourse::findOrFail($request->course_id);

        if ($role === 'HOD' && $course->offering_branch !== $branch) {
            return response()->json(['status' => 'ERROR', 'message' => 'You can only assign faculty to courses offered by your department.'], 403);
        }

        $faculty = StaffProfile::where('mobile_no', $request->faculty_staff_id)
            ->orWhere('id', $request->faculty_staff_id)
            ->first();

        if ($faculty) {
            $course->faculty_staff_id = $faculty->mobile_no ?? $faculty->id;
            $course->faculty_name = $faculty->name;
            $course->faculty_phone = $faculty->mobile_no ?? '';
            $course->save();

            // Also update OeVirtualClassroom records
            OeVirtualClassroom::where('oe_course_id', $course->id)->update([
                'assigned_faculty_id' => $course->faculty_staff_id
            ]);
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => "Faculty in charge updated to {$course->faculty_name}.",
            'faculty_name' => $course->faculty_name,
        ]);
    }

    /**
     * Save Internship Exemptions for own-branch students (registered or unregistered).
     */
    public function saveInternshipExemptions(Request $request)
    {
        $role = Session::get('userRole');
        $userBranch = strtoupper(trim((string)Session::get('userBranch', '')));

        if (!in_array($role, ['HOD', 'Super_Admin', 'Principal', 'Admin'])) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unauthorized.'], 403);
        }

        $targetBranch = strtoupper(trim((string)$request->input('branch', $userBranch)));
        if ($role === 'HOD' && $targetBranch !== $userBranch) {
            return response()->json(['status' => 'ERROR', 'message' => 'You can only mark internship students for your own department.'], 403);
        }

        $exemptAdmNos = array_values(array_unique(array_filter((array)$request->input('exempt_adm_nos', []))));

        $branchStudents = Student::where('branch', $targetBranch)
            ->where('semester', 5)
            ->where('status', 'Approved')
            ->get();

        $markedCount = 0;
        $unmarkedCount = 0;
        $now = now();
        $actorId = (string)Session::get('userId');

        DB::transaction(function () use ($branchStudents, $exemptAdmNos, $targetBranch, $now, $actorId, &$markedCount, &$unmarkedCount) {
            foreach ($branchStudents as $student) {
                $admNo = $student->adm_no;
                $isMarked = in_array($admNo, $exemptAdmNos, true);
                $existing = OeRegistration::where('student_adm_no', $admNo)->first();

                if ($isMarked) {
                    if ($existing) {
                        $existing->allotted_course_id = null;
                        $existing->allocation_source = 'internship_exempt';
                        $existing->status = 'finalized';
                        $existing->is_internship_exempt = true;
                        $existing->exempted_by = $actorId;
                        $existing->exempted_at = $now;
                        $existing->save();
                    } else {
                        OeRegistration::create([
                            'student_adm_no' => $admNo,
                            'sbte_reg_no' => $student->sbte_reg_no ?: $student->reg_no,
                            'student_name' => $student->name,
                            'parent_branch' => $targetBranch,
                            'allotted_course_id' => null,
                            'allocation_source' => 'internship_exempt',
                            'status' => 'finalized',
                            'is_internship_exempt' => true,
                            'exempted_by' => $actorId,
                            'exempted_at' => $now,
                        ]);
                    }
                    OeVirtualClassroom::where('student_adm_no', $admNo)->delete();
                    $markedCount++;
                } elseif ($existing && $existing->is_internship_exempt) {
                    if ($existing->hasAllFiveOptions()) {
                        $existing->is_internship_exempt = false;
                        $existing->exempted_by = null;
                        $existing->exempted_at = null;
                        $existing->allocation_source = null;
                        $existing->allotted_course_id = null;
                        $existing->status = 'submitted';
                        $existing->save();
                    } else {
                        $existing->delete();
                    }
                    $unmarkedCount++;
                }
            }
        });

        return response()->json([
            'status' => 'SUCCESS',
            'message' => "{$targetBranch} Internship exemptions saved: {$markedCount} student(s) marked as Internship Exempted" . ($unmarkedCount > 0 ? ", {$unmarkedCount} unmarked." : '.') . " Admin can now re-run allocation & finalize.",
            'marked_count' => $markedCount,
            'unmarked_count' => $unmarkedCount,
        ]);
    }
}
