<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // menambahkan kolom major_id sementara boleh kosong
        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreignId('major_id')
                ->nullable()
                ->after('grade_level')
                ->constrained('majors');
        });

        // mengambil seluruh data jurusan lama
        $oldMajors = DB::table('school_classes')
            ->select('major')
            ->distinct()
            ->whereNotNull('major')
            ->pluck('major');

        // memindahakn jurusan lama ke majors.
        foreach ($oldMajors as $majorName) {
            DB::table('majors')->updateOrInsert(
                ['name' => trim($majorName)],
                ['status' => 'active']
            );
        }

        // menghubungkan kelas dan jurusan berdasarkan nama
        $classes = DB::table('school_classes')->get();


        foreach ($classes as $class) {
            // lewati kelasyang belum memiliki nama jurusan
            if ($class->major === null || trim($class->major) === '') {
                continue;
            }

            $majorId = DB::table('majors')
            ->where('name', trim($class->major))
            ->value('id');


            DB::table('school_classes')
            ->where('id',$class->id)
            ->update(['major_id' => $majorId]);
        }

        // memastikan semua kelas sudah memiliki jurusan
        $unmappedClasses = DB::table('school_classes')
            ->whereNull('major_id')
            ->count();

        if ($unmappedClasses > 0) {
            throw new RuntimeException(
                'masih ada kelas yang belum memiliki jurusan'
            );
        }


        //  menjadikan major_id wajib diisi.
        Schema::table('school_classes', function (Blueprint $table) {
            $table->unsignedBigInteger('major_id')
                ->nullable(false)
                ->change();
        });

        // menghapus kolom major lama
        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropColumn('major');
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // mengembalikan kolom major lama
        Schema::table('school_classes', function (Blueprint $table) {
            $table->string('major', 100)->nullable();
        });

        // mengembalikan nama jurusan berdasarkan relasi table major_id
        $classes = DB::table('school_classes')->get();


        foreach ($classes as $class) {
            $majorName = DB::table('majors')
                ->where('id', $class->major_id)
                ->value('name');

            DB::table('school_classes')
                ->where('id', $class->id)
                ->update(['major' => $majorName]);
        }

        //  menghapus foreign key dalam kolom majot_id
        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropForeign(['major_id']);
            $table->dropColumn('major_id');
        });
    }
};
