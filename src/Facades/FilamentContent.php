<?php

namespace Xentixar\FilamentContent\Facades;

use Illuminate\Support\Facades\Facade;
use Xentixar\FilamentContent\FilamentContentManager;

/**
 * @method static \Xentixar\FilamentContent\Modules\ModuleManager modules()
 * @method static \Xentixar\FilamentContent\ContentTypes\ContentTypeRegistry contentTypes()
 * @method static \Xentixar\FilamentContent\Taxonomies\TaxonomyRegistry taxonomies()
 * @method static \Xentixar\FilamentContent\Themes\ThemeRegistry themes()
 * @method static \Xentixar\FilamentContent\Search\SearchManager search()
 * @method static \Xentixar\FilamentContent\Blocks\BlockRegistry blocks()
 * @method static \Xentixar\FilamentContent\Localization\LocaleManager locale()
 * @method static mixed config(string $key, mixed $default = null)
 *
 * @see \Xentixar\FilamentContent\FilamentContentManager
 */
class FilamentContent extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FilamentContentManager::class;
    }
}
