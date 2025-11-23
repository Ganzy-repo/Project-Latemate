<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('late_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('student_name'); // MANUAL INPUT
            $table->string('class'); // MANUAL INPUT
            $table->string('major'); // MANUAL INPUT
            $table->string('homeroom_teacher'); // MANUAL INPUT
            $table->date('date');
            $table->time('time'); // KOLOM TIME
            $table->text('reason');
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('late_attendances');
    }
};