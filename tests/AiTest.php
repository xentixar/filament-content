<?php

namespace Xentixar\FilamentContent\Tests;

use Illuminate\Support\Facades\Http;
use Xentixar\FilamentContent\Ai\AiClient;
use Xentixar\FilamentContent\Ai\ContentAssistant;
use Xentixar\FilamentContent\Blocks\BlockRegistry;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Models\ContentEntry;

class AiTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('filament-content.modules.ai', true);
        $app['config']->set('filament-content.ai.api_key', 'test-key');
        $app['config']->set('filament-content.ai.base_url', 'https://api.openai.com/v1');
        $app['config']->set('filament-content.ai.model', 'gpt-4o-mini');
    }

    public function test_ai_client_calls_openai_compatible_chat_completions_endpoint(): void
    {
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'A helpful summary.']],
                ],
            ]),
        ]);

        $result = app(AiClient::class)->complete('Summarize this post.');

        $this->assertSame('A helpful summary.', $result);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://api.openai.com/v1/chat/completions'
                && $request['model'] === 'gpt-4o-mini'
                && $request['messages'][0]['content'] === 'Summarize this post.';
        });
    }

    public function test_content_assistant_generates_truncated_excerpt_and_meta_description(): void
    {
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::sequence()
                ->push(['choices' => [['message' => ['content' => str_repeat('A', 600)]]]])
                ->push(['choices' => [['message' => ['content' => str_repeat('B', 400)]]]]),
        ]);

        $assistant = app(ContentAssistant::class);

        $this->assertSame(500, strlen($assistant->generateExcerpt('Title', 'Body text.')));
        $this->assertSame(320, strlen($assistant->generateMetaDescription('Title', 'Body text.')));
    }

    public function test_content_entry_plain_text_body_supports_rich_text_and_blocks(): void
    {
        $richTextEntry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'rich-text',
            'title' => 'Rich Text',
            'status' => 'draft',
            'data' => ['body' => '<p>Hello <strong>world</strong>.</p>'],
        ]);

        $this->assertSame('Hello world.', $richTextEntry->plainTextBody());

        $blockEntry = ContentEntry::query()->create([
            'content_type' => BlogPost::slug(),
            'slug' => 'blocks',
            'title' => 'Blocks',
            'status' => 'draft',
            'data' => [
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'data' => ['content' => 'Block paragraph.'],
                    ],
                ],
            ],
        ]);

        $this->assertSame('Block paragraph.', $blockEntry->plainTextBody());
        $this->assertNotEmpty(app(BlockRegistry::class)->render($blockEntry->blocks()));
    }
}
