<?php

use App\Livewire\SetupWizard;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class)->group('setup-wizard');

beforeEach(function () {
    // Ensure installed.txt does not exist before each test
    $path = storage_path('app/installed.txt');
    if (File::exists($path)) {
        File::delete($path);
    }
});

test('setup wizard route loads the Livewire component', function () {
    $response = $this->get('/setup');
    $response->assertStatus(200);
    $response->assertSeeLivewire('setup-wizard');
});

test('finalizing installation creates installed lock file', function () {
    // Mount component and jump to step 5
    Livewire::test(SetupWizard::class)
        ->set('step', 5)
        ->call('finalizeInstallation')
        ->assertRedirect('/');

    $this->assertTrue(File::exists(storage_path('app/installed.txt')));
});
