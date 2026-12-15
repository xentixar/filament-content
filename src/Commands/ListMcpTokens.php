<?php

namespace Xentixar\FilamentContent\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Xentixar\FilamentContent\Mcp\TokenManager;

class ListMcpTokens extends Command
{
    protected $signature = 'filament-content:mcp-token:list';

    protected $description = 'List Filament Content MCP bearer tokens and their effective expiry';

    public function handle(TokenManager $tokens): int
    {
        $rows = [];

        foreach ($tokens->query()->latest()->get() as $token) {
            $expiration = $tokens->effectiveExpiration($token);
            $rows[] = [
                (string) $token->getKey(),
                OutputFormatter::escape((string) $token->getAttribute('name')),
                (string) $token->getAttribute('tokenable_id'),
                $token->can(TokenManager::WRITE) ? 'Read and write' : 'Read',
                $expiration?->toIso8601String() ?? 'Never',
                $expiration?->isPast() ? 'Expired' : 'Active',
            ];
        }

        $this->table(['ID', 'Name', 'Owner ID', 'Access', 'Expires', 'Status'], $rows);

        return self::SUCCESS;
    }
}
