<?php

namespace App\Models\General\World;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\State;

class People extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'full_name',
        'short_name',
        'national_id',
        'passport',
        'nationality',
        'email',
        'phone',
        'address',
        'country_id',
        'state_id',
        'city_id',
        'job_title',
        'department',
        'company_id',
        'bank_name',
        'iban',
        'user_related',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
