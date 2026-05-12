<?php

namespace App\Console\Commands;

use App\Models\Module;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

#[Signature('erp:scaffold-panels')]
#[Description('Scaffold Filament panels for all ERP sectors from the modules table')]
class ScaffoldSectorPanels extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $sectors = Module::where('type', 'sector')->get();

        if ($sectors->isEmpty()) {
            $this->error('No sector modules found in the database.');

            return;
        }

        foreach ($sectors as $sector) {
            $panelId = $sector->route;
            $this->info("Scaffolding panel for sector: {$sector->getTranslation('name', 'en')} ({$panelId})");

            // 1. Generate the panel
            Artisan::call('make:filament-panel', [
                'id' => $panelId,
                '--force' => true,
                '--no-interaction' => true,
            ]);

            // 2. Post-process the generated provider to add login and configuration
            $this->configurePanelProvider($panelId, $sector);
        }

        $this->info('All sector panels have been scaffolded successfully.');
    }

    protected function configurePanelProvider(string $id, Module $sector): void
    {
        $className = Str::studly($id).'PanelProvider';
        $path = app_path("Providers/Filament/{$className}.php");

        if (! File::exists($path)) {
            $this->warn("Could not find generated provider at: {$path}");

            return;
        }

        $content = File::get($path);

        // Add ->login() to the panel definition
        // We look for ->path('...') and append ->login() after it
        $pattern = "/->path\('{$id}'\)/";
        $replacement = "->path('{$id}')\n            ->login()";

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $replacement, $content);
        }

        // Optional: Customize colors based on sector if needed, but for now we keep the default or Amber.
        // The user might want specific colors per sector in the future.

        File::put($path, $content);
    }
}
