<?php

namespace Xentixar\FilamentContent\Mcp\Tools;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;
use Xentixar\FilamentContent\Mcp\ContentCollections;

abstract class ContentTool extends Tool
{
    public function handle(Request $request, ContentCollections $collections): Response|ResponseFactory
    {
        $unknown = array_diff_key($request->all(), (array) ($this->toArray()['inputSchema']['properties'] ?? []));

        if ($unknown !== []) {
            throw ValidationException::withMessages(['arguments' => 'Unknown fields: '.implode(', ', array_keys($unknown))]);
        }

        try {
            return Response::structured($this->execute($request, $collections));
        } catch (UniqueConstraintViolationException) {
            return Response::error('A record with those unique fields already exists. List the collection before retrying.');
        }
    }

    /** @return array<string, mixed> */
    abstract protected function execute(Request $request, ContentCollections $collections): array;

    public function toArray(): array
    {
        if (config('filament-content.mcp.oauth', false)) {
            $this->setMeta('securitySchemes', [['type' => 'oauth2', 'scopes' => ['mcp:use']]]);
        }

        return parent::toArray();
    }
}
