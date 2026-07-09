<?php

namespace Xentixar\FilamentContent;

use Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry;
use Xentixar\FilamentContent\Modules\ModuleManager;
use Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry;

class FilamentContentManager
{
    public function __construct(
        protected ModuleManager $modules,
        protected ContentTypeRegistry $contentTypes,
        protected TaxonomyRegistry $taxonomies,
    ) {}

    public function modules(): ModuleManager
    {
        return $this->modules;
    }

    public function contentTypes(): ContentTypeRegistry
    {
        return $this->contentTypes;
    }

    public function taxonomies(): TaxonomyRegistry
    {
        return $this->taxonomies;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return config("filament-content.{$key}", $default);
    }
}
