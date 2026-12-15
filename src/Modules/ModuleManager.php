<?php

namespace Xentixar\FilamentContent\Modules;

use Illuminate\Support\Collection;
use Xentixar\FilamentContent\Contracts\Module;

class ModuleManager
{
    /** @var array<string, class-string<Module>> */
    protected array $modules = [
        'frontend' => Modules\FrontendModule::class,
        'themes' => Modules\ThemesModule::class,
        'block_builder' => Modules\BlockBuilderModule::class,
        'seo' => Modules\SeoModule::class,
        'search' => Modules\SearchModule::class,
        'media' => Modules\MediaModule::class,
        'api' => Modules\ApiModule::class,
        'mcp' => Modules\McpModule::class,
        'localization' => Modules\LocalizationModule::class,
        'comments' => Modules\CommentsModule::class,
        'analytics' => Modules\AnalyticsModule::class,
        'ai' => Modules\AiModule::class,
        'newsletter' => Modules\NewsletterModule::class,
        'password_protection' => Modules\PasswordProtectionModule::class,
    ];

    /** @var Collection<string, Module> */
    protected Collection $resolved;

    public function __construct()
    {
        $this->resolved = collect();
    }

    public function register(string $name, string $moduleClass): void
    {
        /** @var class-string<Module> $moduleClass */
        $this->modules[$name] = $moduleClass;
    }

    public function enabled(string $name): bool
    {
        return (bool) config("filament-content.modules.{$name}", false);
    }

    /** @return Collection<string, Module> */
    public function enabledModules(): Collection
    {
        return collect($this->modules)
            ->filter(fn (string $class, string $name) => $this->enabled($name))
            ->map(fn (string $class) => $this->resolve($class));
    }

    public function bootEnabledModules(): void
    {
        $this->enabledModules()->each(function (Module $module): void {
            $module->register();
            $module->boot();
        });
    }

    protected function resolve(string $class): Module
    {
        if (! $this->resolved->has($class)) {
            $this->resolved->put($class, app($class));
        }

        $module = $this->resolved->get($class);

        if (! $module instanceof Module) {
            throw new \RuntimeException("Module [{$class}] could not be resolved.");
        }

        return $module;
    }
}
