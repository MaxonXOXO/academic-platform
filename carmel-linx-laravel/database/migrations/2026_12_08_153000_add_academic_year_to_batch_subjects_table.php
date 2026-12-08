<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('batch_subjects', 'academic_year')) {
            Schema::table('batch_subjects', function (Blueprint $table) {
                $table->string('academic_year', 20)->nullable()->after('semester')->index('idx_bs_academic_year');
            });
        }

        // Backfill academic_year from batch_year + floor((semester - 1) / 2)
        $r21Years = DB::table('class_management')->pluck('batch_year', 'classroom_id')->toArray();
        $r26Years = DB::table('r26_class_management')->pluck('batch_year', 'classroom_id')->toArray();
        $yearMap = $r21Years + $r26Years;

        $subjects = DB::table('batch_subjects')->select('id', 'classroom_id', 'semester', 'academic_year')->get();
        foreach ($subjects as $s) {
            if (!empty($s->academic_year)) {
                continue;
            }
            $batchYear = $yearMap[$s->classroom_id] ?? null;
            if (!$batchYear && preg_match('/_(\d{4})_\d{4}/', (string)$s->classroom_id, $m)) {
                $batchYear = (int)$m[1];
            }
            if ($batchYear) {
                $sem = max(1, (int)$s->semester);
                $startYear = (int)$batchYear + intdiv($sem - 1, 2);
                $ay = $startYear . '-' . ($startYear + 1);
                DB::table('batch_subjects')->where('id', $s->id)->update(['academic_year' => $ay]);
            }
        }

        // Seed active academic context in system_settings
        foreach ([
            'active_academic_year' => '2026-2027',
            'active_term' => 'EVEN',
        ] as $k => $v) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $k],
                ['value' => $v, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('batch_subjects', 'academic_year')) {
            Schema::table('batch_subjects', function (Blueprint $table) {
                $table->dropIndex('idx_bs_academic_year');
                $table->dropColumn('academic_year');
            });
        }
    }
};
