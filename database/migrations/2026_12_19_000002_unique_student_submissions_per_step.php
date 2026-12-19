<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Siswa menekan kirim dua kali bisa meninggalkan baris ganda; simpan yang terbaru.
        $ganda = DB::table('student_submissions')
            ->select('user_id', 'step_key', DB::raw('MAX(id) as terbaru'))
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'step_key')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($ganda as $g) {
            DB::table('student_submissions')
                ->where('user_id', $g->user_id)->where('step_key', $g->step_key)->where('id', '<', $g->terbaru)
                ->delete();
        }

        Schema::table('student_submissions', function (Blueprint $table) {
            $table->unique(['user_id', 'step_key']);
        });
    }

    public function down(): void
    {
        Schema::table('student_submissions', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'step_key']);
        });
    }
};
