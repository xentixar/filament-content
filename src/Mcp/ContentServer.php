<?php

namespace Xentixar\FilamentContent\Mcp;

use Laravel\Mcp\Server;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\Tools\DescribeContent;
use Xentixar\FilamentContent\Mcp\Tools\ListContent;
use Xentixar\FilamentContent\Mcp\Tools\ModerateContent;
use Xentixar\FilamentContent\Mcp\Tools\ReadContent;
use Xentixar\FilamentContent\Mcp\Tools\RemoveFeaturedImage;
use Xentixar\FilamentContent\Mcp\Tools\SaveAuthor;
use Xentixar\FilamentContent\Mcp\Tools\SaveEntry;
use Xentixar\FilamentContent\Mcp\Tools\SaveTerm;
use Xentixar\FilamentContent\Mcp\Tools\UploadFeaturedImage;

class ContentServer extends Server
{
    protected string $name = 'Filament Content';

    protected string $version = '1.0.0';

    protected string $instructions = 'Use describe_content to discover collections, list_content to find record IDs, and read_content to retrieve a record. The save tools create records when ID is omitted and update the selected record when ID is supplied. New entries default to drafts.';

    protected array $tools = [
        DescribeContent::class,
        ListContent::class,
        ReadContent::class,
    ];

    protected function boot(): void
    {
        if (config('filament-content.mcp.write', false)) {
            array_push($this->tools, SaveEntry::class, SaveTerm::class, SaveAuthor::class);

            if (FilamentContent::modules()->enabled('media') && FilamentContent::contentTypes()->has(BlogPost::slug())) {
                array_push($this->tools, UploadFeaturedImage::class, RemoveFeaturedImage::class);
            }

            if (FilamentContent::modules()->enabled('comments') || FilamentContent::modules()->enabled('newsletter')) {
                $this->tools[] = ModerateContent::class;
            }
        }
    }
}
