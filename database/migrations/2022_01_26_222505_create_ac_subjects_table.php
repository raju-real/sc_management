<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ac_subjects', function (Blueprint $table) {
            $table->id();
            $table->integer('class_id');
            $table->integer('department_id')->nullable();
            $table->integer('religion_id')->default(0)->comment('0=>All,1=>Islam,2=>Hinduism,3=>Buddhism,4=>Christianity');
            $table->string('code')->nullable();
            $table->string('name',255)->nullable();
            $table->integer('type')->default(1)->comment('1=>Theory,2=>Practical,3=>Ict,4=>Viva,5=>Term Paper');
            $table->integer('info_type')->default(1)->comment('1=>Compulsory,2=>Optional,3=>Elective');
            $table->integer('full_mark')->default(0);
            $table->integer('theory_full_mark')->default(0);
            $table->integer('theory_pass_mark')->default(0);
            $table->integer('mcq_full_mark')->default(0);
            $table->integer('mcq_pass_mark')->default(0);
            $table->integer('practical_full_mark')->default(0);
            $table->integer('practical_pass_mark')->default(0);
            $table->integer('in_course_mark')->default(0);
            $table->integer('min_in_course_mark')->default(0);
            $table->commonFields();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ac_subjects');
    }
}
