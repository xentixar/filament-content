<?php

namespace Xentixar\FilamentContent;

use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry;
use Xentixar\FilamentContent\Localization\LocaleManager;
use Xentixar\FilamentContent\Modules\ModuleManager;
use Xentixar\FilamentContent\Search\SearchManager;
use Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry;
use Xentixar\FilamentContent\Themes\ThemeRegistry;

class FilamentContentManager
{
    public function __construct(
        protected ModuleManager $modules,
        protected ContentTypeRegistry $contentTypes,
        protected TaxonomyRegistry $taxonomies,
        protected ThemeRegistry $themes,
        protected SearchManager $search,
        protected BlockRegistry $blocks,
        protected LocaleManager $locale,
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

    public function themes(): ThemeRegistry
    {
        return $this->themes;
    }

    public function search(): SearchManager
    {
        return $this->search;
    }

    public function blocks(): BlockRegistry
    {
        return $this->blocks;
    }

    public function locale(): LocaleManager
    {
        return $this->locale;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return config("filament-content.{$key}", $default);
    }
}
