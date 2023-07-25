<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCourse extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('md_course', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('code', 255)->nullable();
            $table->string('name', 255)->nullable();
        });

        Schema::create('md_dosen', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('code', 255)->nullable();
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable()->unique('unique_1');
            $table->string('password', 255)->nullable();
            $table->string('phone', 255)->nullable();
        });

        Schema::create('md_class', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('code', 255)->nullable();
            $table->string('name', 255)->nullable();
        });

        Schema::create('md_dosen_course', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('md_dosen_id')->nullable()->index('index_1');
            $table->integer('md_course_id')->nullable()->index('index_2');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('md_course');
        Schema::dropIfExists('md_dosen');
        Schema::dropIfExists('md_class');
        Schema::dropIfExists('md_dosen_course');
    }
}
