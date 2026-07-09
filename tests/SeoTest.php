<?php

namespace Xentixar\FilamentContent\Tests;

use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;
use Xentixar\FilamentContent\Models\Term;
use Xentixar\FilamentContent\Taxonomies\Category;

class SeoTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.frontend', true);
        $app['config']->set('filament-content.modules.search', true);
    }

    public function test_sitemap_lists_published_posts(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'status' => 'draft',
        ]);

        $this->get(route('filament-content.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('filament-content.blog.index'), false)
            ->assertSee(route('filament-content.blog.show', 'hello-world'), false)
            ->assertDontSee('draft-post');
    }

    public function test_content_entry_exposes_structured_data(): void
    {
        $post = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'seo' => [
                'meta_title' => 'Custom SEO Title',
                'meta_description' => 'Custom description.',
            ],
            'data' => ['excerpt' => 'Fallback excerpt.'],
        ]);

        $data = $post->structuredData();

        $this->assertSame('BlogPosting', $data['@type']);
        $this->assertSame('Custom SEO Title', $data['headline']);
        $this->assertSame('Custom description.', $data['description']);
        $this->assertSame($post->url(), $data['url']);
    }

    public function test_blog_show_includes_structured_data(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['excerpt' => 'A short summary.'],
        ]);

        $this->get(route('filament-content.blog.show', 'hello-world'))
            ->assertOk()
            ->assertSee('application/ld+json', false)
            ->assertSee('BlogPosting', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('og:title', false);
    }

    public function test_blog_index_includes_page_meta_tags(): void
    {
        $this->get(route('filament-content.blog.index'))
            ->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('WebSite', false);
    }

    public function test_search_page_includes_page_meta_tags(): void
    {
        ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'hello-world',
            'title' => 'Hello World',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'data' => ['body' => '<p>Filament content management.</p>'],
        ]);

        $this->get(route('filament-content.blog.search', ['q' => 'Filament']))
            ->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('Search: Filament', false);
    }

    public function test_taxonomy_page_includes_page_meta_tags(): void
    {
        $term = Term::query()->create([
            'taxonomy' => Category::slug(),
            'slug' => 'news',
            'name' => 'News',
            'description' => 'Latest news and updates.',
        ]);

        $this->get(route('filament-content.taxonomy.category', 'news'))
            ->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('Latest news and updates.', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('CollectionPage', false);
    }
}
