<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oe_registrations', function (Blueprint $table) {
            $table->unsignedBigInteger('option_1_course_id')->nullable()->change();
            $table->unsignedBigInteger('option_2_course_id')->nullable()->change();
            $table->unsignedBigInteger('option_3_course_id')->nullable()->change();
            $table->unsignedBigInteger('option_4_course_id')->nullable()->change();
            $table->unsignedBigInteger('option_5_course_id')->nullable()->change();
            $table->dateTime('registered_at')->nullable()->change();

            if (!Schema::hasColumn('oe_registrations', 'is_internship_exempt')) {
                $table->boolean('is_internship_exempt')->default(false)->after('status');
            }
            if (!Schema::hasColumn('oe_registrations', 'exempted_by')) {
                $table->string('exempted_by', 50)->nullable()->after('is_internship_exempt');
            }
            if (!Schema::hasColumn('oe_registrations', 'exempted_at')) {
                $table->timestamp('exempted_at')->nullable()->after('exempted_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('oe_registrations', function (Blueprint $table) {
            $table->dropColumn(['is_internship_exempt', 'exempted_by', 'exempted_at']);
        });
    }
};
