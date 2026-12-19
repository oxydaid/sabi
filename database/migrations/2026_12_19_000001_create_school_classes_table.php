<?php

use App\Models\SchoolClass;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('school_name', 100);
            $table->string('name', 50);
            $table->string('code', 10)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_class_id')->nullable()->after('no_absen')->constrained('school_classes');
        });

        // Siswa yang sudah terdaftar tetap bisa masuk lewat kode "Kelas Lama".
        if (DB::table('users')->where('is_admin', false)->exists()) {
            $id = DB::table('school_classes')->insertGetId([
                'school_name' => 'Data Lama',
                'name' => 'Kelas Lama',
                'code' => SchoolClass::generateCode(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')->where('is_admin', false)->update(['school_class_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_class_id');
        });

        Schema::dropIfExists('school_classes');
    }
};
