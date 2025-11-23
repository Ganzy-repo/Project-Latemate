<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('late_attendances', function (Blueprint $table) {
            // Hapus foreign key constraint
            $table->dropForeign(['student_id']);
            // Hapus kolom student_id
            $table->dropColumn('student_id');
        });
    }

    public function down()
    {
        Schema::table('late_attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('student_id')->nullable();
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }
};