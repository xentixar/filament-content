<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Xentixar\FilamentContent\Enums\PublicationStatus;
use Xentixar\FilamentContent\Facades\FilamentContent;
use Xentixar\FilamentContent\Mcp\ContentCollections;

#[IsReadOnly]
#[IsOpenWorld(false)]
class DescribeContent extends ContentTool
{
    protected string $name = 'describe_content';

    protected string $description = 'Discover the content collections available to your account and which ones support writing.';

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $available = [];

        foreach ($collections->labels() as $key => $label) {
            if ($collections->allows($request, $key)) {
                $available[] = ['collection' => $key, 'label' => $label, 'writable' => $collections->allows($request, $key, write: true)];
            }
        }

        return [
            'collections' => $available,
            'publication_statuses' => array_column(PublicationStatus::cases(), 'value'),
            'locales' => FilamentContent::locale()->enabled() ? array_keys(FilamentContent::locale()->supported()) : [],
        ];
    }
}
