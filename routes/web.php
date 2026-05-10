<?php

use App\Livewire\SetupWizard;
use Illuminate\Support\Facades\Route;

Route::get('/setup', SetupWizard::class)->name('setup');
