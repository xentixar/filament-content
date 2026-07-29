<?php

namespace Xentixar\FilamentContent\Tests;

use Carbon\Carbon;
use ReflectionMethod;
use Xentixar\FilamentContent\FilamentContentServiceProvider;

class MigrationPublishPathsTest extends TestCase
{
    public function test_migration_publish_paths_have_unique_time_prefixes(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 7, 29, 12, 0, 0));

        $provider = new class($this->app) extends FilamentContentServiceProvider
        {
            public array $publishedPaths = [];

            public function publishes(array $paths, $groups = null): void
            {
                $this->publishedPaths = $paths;
            }
        };

        try {
            $method = new ReflectionMethod($provider, 'registerMigrationPublishPaths');
            $method->setAccessible(true);
            $method->invoke($provider);

            $destPaths = array_values($provider->publishedPaths);

            $timePrefixes = array_map(function (string $path): string {
                $basename = basename($path);

                preg_match('/^(\d{4}_\d{2}_\d{2}_\d{6})_/', $basename, $matches);

                return $matches[1] ?? '';
            }, $destPaths);

            $this->assertNotContains('', $timePrefixes, 'Expected migration timestamps in file names.');
            $this->assertCount(count($destPaths), array_unique($timePrefixes));

            $migrationNames = array_map(function (string $path): string {
                return preg_replace('/^\d{4}_\d{2}_\d{2}_\d{6}_/', '', basename($path, '.php'));
            }, $destPaths);

            $entriesIdx = array_search('create_content_entries_table', $migrationNames);
            $authorsIdx = array_search('create_content_authors_table', $migrationNames);
            $commentsIdx = array_search('create_content_comments_table', $migrationNames);
            $termsIdx = array_search('create_content_terms_table', $migrationNames);

            $this->assertLessThan($entriesIdx, $authorsIdx, 'Authors must migrate before entries.');
            $this->assertLessThan($commentsIdx, $entriesIdx, 'Entries must migrate before comments.');
            $this->assertLessThan($termsIdx, $entriesIdx, 'Entries must migrate before terms.');
        } finally {
            Carbon::setTestNow();
        }
    }
}
