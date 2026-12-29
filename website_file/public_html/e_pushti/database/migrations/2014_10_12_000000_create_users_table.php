<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('dob');
            $table->string('type')->default('student');
            $table->boolean('enrolled')->default(1); // only input 0 or 1
            $table->text('school_name');
            $table->text('profession');
            $table->text('district');
            $table->text('eunion')->nullable();
            $table->text('sub_district');
            $table->string('class')->nullable();
            $table->string('gender');
            $table->string('phone_no');
            $table->string('password');
            $table->text('present_address');
            $table->string('division');
            $table->string('is_club_member');
            $table->string('image')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
