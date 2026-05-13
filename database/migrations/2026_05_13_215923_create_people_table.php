<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('short_name')->nullable();
            $table->string('national_id')->nullable();
            $table->string('passport')->nullable();
            $table->string('nationality')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('second_phone')->nullable();
            $table->string('address')->nullable();
            $table->foreignIdFor(\Nnjeim\World\Models\Country::class, 'country_id')->nullable();
            $table->foreignIdFor(\Nnjeim\World\Models\State::class,'state_id')->nullable();
            $table->foreignIdFor(\Nnjeim\World\Models\City::class,'city_id')->nullable();
            $table->string('job_title')->nullable();
            $table->string('department')->nullable();
            $table->string('company_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('iban')->nullable();
            $table->foreignIdFor(\App\Models\User::class,'user_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
