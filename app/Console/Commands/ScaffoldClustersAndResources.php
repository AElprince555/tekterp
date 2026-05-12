<?php

namespace App\Console\Commands;

use App\Models\Module;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

#[Signature('erp:scaffold-hierarchy')]
#[Description('Scaffold Filament Clusters and Resources based on the Module database hierarchy')]
class ScaffoldClustersAndResources extends Command
{
    public function handle(): void
    {
        $this->info('Starting ERP Hierarchy Scaffolding...');

        $this->updatePanelProviders();
        $this->scaffoldClusters();

        $this->info('Scaffolding completed successfully!');
    }

    protected function updatePanelProviders(): void
    {
        $this->info('Updating Panel Providers to discover clusters...');
        $files = File::files(app_path('Providers/Filament'));

        foreach ($files as $file) {
            $content = File::get($file->getRealPath());
            $panelName = Str::before($file->getFilename(), 'PanelProvider');

            if (str_contains($content, 'discoverClusters')) {
                continue;
            }

            $search = '->discoverPages(';
            $replace = "->discoverClusters(in: app_path('Filament/{$panelName}/Clusters'), for: 'App\Filament\\{$panelName}\Clusters')\n            ->discoverPages(";

            if (str_contains($content, $search)) {
                $content = str_replace($search, $replace, $content);
                File::put($file->getRealPath(), $content);
                $this->info("Updated {$file->getFilename()} with discoverClusters.");
            }
        }
    }

    protected function scaffoldClusters(): void
    {
        $this->info('Scaffolding Clusters (Level 2 Modules)...');
        $subModules = Module::where('level', 2)->get();

        foreach ($subModules as $subModule) {
            $sector = $subModule->parent;
            if (! $sector) {
                continue;
            }

            $cleanName = preg_replace('/[^A-Za-z0-9 ]/', ' ', $subModule->getTranslation('name', 'en'));
            $clusterName = Str::studly($cleanName);
            $panelId = $sector->route;

            $this->info("Generating Cluster: {$clusterName} in Panel: {$panelId}");

            Artisan::call('make:filament-cluster', [
                'name' => $clusterName,
                '--panel' => $panelId,
                '--force' => true,
                '--no-interaction' => true,
            ]);

            $this->configureCluster($clusterName, $panelId);
        }
    }

    protected function configureCluster(string $name, string $panelId): void
    {
        $panelNamespace = Str::studly($panelId);
        $clusterPath = app_path("Filament/{$panelNamespace}/Clusters/{$name}/{$name}Cluster.php");

        if (! File::exists($clusterPath)) {
            // Check if it's just in Clusters directory without subfolder (standard Filament behavior varies)
            $clusterPath = app_path("Filament/{$panelNamespace}/Clusters/{$name}.php");
        }

        if (! File::exists($clusterPath)) {
            $this->warn("Cluster file not found at: {$clusterPath}");

            return;
        }

        $content = File::get($clusterPath);

        if (! str_contains($content, 'SubNavigationPosition')) {
            $content = str_replace(
                'use Filament\Clusters\Cluster;',
                "use Filament\Clusters\Cluster;\nuse Filament\Pages\Enums\SubNavigationPosition;",
                $content
            );

            $content = str_replace(
                '{',
                "{\n    protected static ?SubNavigationPosition \$subNavigationPosition = SubNavigationPosition::Top;\n",
                $content
            );

            File::put($clusterPath, $content);
        }
    }
}
