<?php

namespace Xentixar\FilamentContent\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'filament-content:install {--force : Overwrite existing published files}';

    protected $description = 'Install Filament Content';

    public function handle(): int
    {
        $this->call('vendor:publish', [
            '--tag' => 'filament-content-config',
            '--force' => $this->option('force'),
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'filament-content-migrations',
            '--force' => $this->option('force'),
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'filament-content-themes',
            '--force' => $this->option('force'),
        ]);

        $this->components->info('Filament Content installed successfully.');
        $this->components->warn('Register the plugin in your panel provider:');
        $this->line('  ->plugins([\\Xentixar\\FilamentContent\\FilamentContentPlugin::make()])');

        return self::SUCCESS;
    }
}
