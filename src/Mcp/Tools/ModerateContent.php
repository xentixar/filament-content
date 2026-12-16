<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Xentixar\FilamentContent\Enums\CommentStatus;
use Xentixar\FilamentContent\Enums\NewsletterStatus;
use Xentixar\FilamentContent\Mcp\ContentCollections;
use Xentixar\FilamentContent\Models\ContentComment;
use Xentixar\FilamentContent\Models\NewsletterSubscriber;

#[IsDestructive]
#[IsIdempotent]
#[IsOpenWorld(false)]
class ModerateContent extends ContentTool
{
    protected string $name = 'moderate_content';

    protected string $description = 'Set the status of an existing comment or newsletter subscriber when its module is enabled. Comments can be approved or marked as spam. Subscribers can be unsubscribed or resubscribed.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'collection' => $schema->string()->enum(['comments', 'newsletter'])->required(),
            'id' => $schema->integer()->min(1)->required(),
            'status' => $schema->string()->enum(['approved', 'spam', 'subscribed', 'unsubscribed'])->required(),
        ];
    }

    protected function execute(Request $request, ContentCollections $collections): array
    {
        $data = $request->validate([
            'collection' => ['required', 'string', Rule::in(array_keys(array_intersect_key($collections->labels(), array_flip(['comments', 'newsletter']))))],
            'id' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', Rule::in($request->get('collection') === 'comments' ? ['approved', 'spam'] : ['subscribed', 'unsubscribed'])],
        ]);

        $collection = $data['collection'];
        $collections->authorize($request, $collection, write: true);
        $status = $data['status'];

        $record = DB::transaction(function () use ($collections, $collection, $data, $status): ContentComment|NewsletterSubscriber {
            $record = $collections->query($collection)->lockForUpdate()->find((int) $data['id']);

            if ($record instanceof ContentComment) {
                $record->update(['status' => CommentStatus::from($status)]);
            } elseif ($record instanceof NewsletterSubscriber) {
                $target = NewsletterStatus::from($status);

                if ($record->status !== $target) {
                    $record->update($target === NewsletterStatus::Subscribed
                        ? ['status' => $target, 'subscribed_at' => now(), 'unsubscribed_at' => null]
                        : ['status' => $target, 'unsubscribed_at' => now()]);
                }
            } else {
                throw ValidationException::withMessages(['id' => 'No record with this ID exists in the selected collection.']);
            }

            return $record;
        }, 3);

        return ['collection' => $collection, 'record' => $collections->record($record)];
    }
}
