<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_members', function (Blueprint $table) {
            $table->id();
            $table->integer('designation_id');
            $table->string('staff_id')->nullable();
            $table->string('english_name');
            $table->string('bangla_name')->nullable();
            $table->integer('gender')->comment('1=>Male,2=>Female');
            $table->string('mobile')->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->string('edu_qualification')->nullable();
            $table->text('bio_data')->nullable();
            $table->text('address')->nullable();
            $table->string('subject')->nullable();
            $table->string('join_date')->nullable();
            $table->string('leaving_date')->nullable();
            $table->string('image')->nullable()->comment('165x207');
            $table->string('cv_path')->nullable();
            $table->string('password')->nullable();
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
        Schema::dropIfExists('staff_members');
    }
}
