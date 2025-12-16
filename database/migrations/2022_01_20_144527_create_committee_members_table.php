<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommitteeMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->integer('committee_id');
            $table->integer('designation_id');
            $table->string('full_name');
            $table->integer('gender')->comment('1=>Male,2=>Female');
            $table->string('mobile');
            $table->string('occupation')->nullable();
            $table->text('bio_data')->nullable();
            $table->text('address')->nullable();
            $table->string('image')->nullable();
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
        Schema::dropIfExists('committee_members');
    }
}
