<?php

use App\Models\General\World\Company;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\State;

return new class extends Migration
{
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
            $table->foreignIdFor(Country::class, 'country_id')->nullable();
            $table->foreignIdFor(State::class, 'state_id')->nullable();
            $table->foreignIdFor(City::class, 'city_id')->nullable();
            $table->string('job_title')->nullable();
            $table->string('department')->nullable();
            $table->foreignIdFor(Company::class, 'company_id')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('iban')->nullable();
            $table->foreignIdFor(User::class, 'user_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
