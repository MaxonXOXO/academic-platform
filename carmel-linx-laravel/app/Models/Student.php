<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $primaryKey = 'reg_no';

    public $incrementing = false;

    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($student) {
            if (empty($student->classroom_id) && !empty($student->branch) && !empty($student->admission_year)) {
                $isLet = ($student->admission_type === 'LET');
                $startYear = $isLet ? ($student->admission_year - 1) : (int)$student->admission_year;
                $endYear = $startYear + 3;
                $student->classroom_id = "{$student->branch}_{$startYear}_{$endYear}";
            }
            if (empty($student->academic_status)) {
                $student->academic_status = 'Active';
            }
        });
    }

    protected $fillable = [
        'reg_no',
        'adm_no',
        'name',
        'email',
        'password',
        'remember_token',
        'phone',
        'branch',
        'admission_year',
        'admission_type',
        'photo_url',
        'classroom_id',
        'semester',
        'status',
        'sbte_reg_no',
        'mentor_mobile_no',
        'annual_income',
        'residential_status',
        'guardian_name',
        'guardian_address',
        'guardian_relationship',
        'guardian_mobile',
        'scholarships',
        'is_fee_waiver',
        'profile_verified_at',
        'profile_verified_by',
        'academic_status',
        'status_notes',
        'date_of_birth',
        'application_no',
        'quota',
        'date_of_joining',
    ];

    protected $hidden = [
        'password',
    ];

    protected $appends = [
        'is_online',
    ];

    public function getIsOnlineAttribute(): bool
    {
        $id = $this->reg_no ?? $this->adm_no ?? null;
        return !empty($id) && \Illuminate\Support\Facades\Cache::has('user_online_' . $id);
    }

    /**
     * Relationship: The classroom this student belongs to.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(ClassManagement::class, 'classroom_id', 'classroom_id');
    }

    /**
     * Relationship: The assigned staff mentor.
     */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(StaffProfile::class, 'mentor_mobile_no', 'mobile_no');
    }

    /**
     * Relationship: Student's online test responses.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(StudentResponse::class, 'reg_no', 'reg_no');
    }

    /**
     * Relationship: Student's academic marks list.
     */
    public function academicMarks(): HasMany
    {
        return $this->hasMany(AcademicMark::class, 'reg_no', 'reg_no');
    }

    /**
     * Scope to order students universally by roll number ascending, then LET last, then name ascending.
     */
    public function scopeOrderByRollOrName($query)
    {
        return $query->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC');
    }

    /**
     * Exclude students marked Discontinued / TC Issued whose last active semester
     * is strictly before the target semester, while keeping them intact in their
     * attended semesters (e.g. S1/S3/S5).
     */
    public function scopeForSemester($query, ?int $targetSemester)
    {
        if (!$targetSemester) {
            return $query;
        }

        return $query->where(function ($q) use ($targetSemester) {
            $q->whereNull('academic_status')
              ->orWhereNotIn('academic_status', ['Discontinued', 'TC Issued'])
              ->orWhere('semester', '>=', $targetSemester);
        });
    }

    public static function getClassroomStudentsQuery($classroomId, ?int $targetSemester = null)
    {
        // Special Handling for Admission 2024 Open Elective Multi-Branch Classrooms
        if (str_contains($classroomId, '_OE') || str_starts_with($classroomId, 'OE_')) {
            $oeStudentAdmNos = \App\Models\OeVirtualClassroom::where('classroom_id', $classroomId)
                ->pluck('student_adm_no')
                ->toArray();

            if (!empty($oeStudentAdmNos)) {
                return self::whereIn('adm_no', $oeStudentAdmNos)
                    ->forSemester($targetSemester)
                    ->orderByRaw('UPPER(branch) ASC, UPPER(name) ASC');
            }
        }

        if (str_ends_with($classroomId, '_LET')) {
            $baseClassroomId = substr($classroomId, 0, -4);
            $baseClassroom = ClassManagement::where('classroom_id', $baseClassroomId)->first()
                ?? R26ClassManagement::where('classroom_id', $baseClassroomId)->first();
            $effectiveSem = $targetSemester ?? ($baseClassroom->current_semester ?? null);

            return self::where('classroom_id', $baseClassroomId)
                ->where(function($q) {
                    $q->where('reg_no', 'like', '%L')
                      ->orWhere('sbte_reg_no', 'like', '%L');
                })
                ->forSemester($effectiveSem ? (int)$effectiveSem : null)
                ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC');
        }

        $classroom = ClassManagement::where('classroom_id', $classroomId)->first()
            ?? R26ClassManagement::where('classroom_id', $classroomId)->first();

        $branch = $classroom->branch ?? null;
        $batchYear = $classroom->batch_year ?? null;
        $effectiveSem = $targetSemester ?? ($classroom->current_semester ?? null);

        return self::where(function($query) use ($classroomId, $branch, $batchYear) {
            $query->where('classroom_id', $classroomId)
                  ->orWhere('classroom_id', str_replace('_', '-', $classroomId))
                  ->orWhere('classroom_id', str_replace('-', '_', $classroomId));
            
            if ($branch && $batchYear) {
                $query->orWhere(function($sub) use ($branch, $batchYear) {
                    $sub->whereNull('classroom_id')
                        ->where('branch', $branch)
                        ->where('admission_year', $batchYear);
                });
            }
        })
        ->forSemester($effectiveSem ? (int)$effectiveSem : null)
        ->orderByRaw('ISNULL(roll_no) ASC, CAST(roll_no AS UNSIGNED) ASC, CASE WHEN admission_type = \'LET\' THEN 1 ELSE 0 END ASC, UPPER(name) ASC');
    }
}
