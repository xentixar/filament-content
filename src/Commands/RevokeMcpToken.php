<?php

namespace Xentixar\FilamentContent\Commands;

use Illuminate\Console\Command;
use Xentixar\FilamentContent\Mcp\TokenManager;

class RevokeMcpToken extends Command
{
    protected $signature = 'filament-content:mcp-token:revoke {id : Token ID from the token list}';

    protected $description = 'Revoke a Filament Content MCP bearer token immediately';

    public function handle(TokenManager $tokens): int
    {
        $id = $this->argument('id');

        if ((! is_int($id) && ! is_string($id)) || ! $tokens->revoke((string) $id)) {
            $this->error('MCP token not found.');

            return self::FAILURE;
        }

        $this->info('MCP token revoked.');

        return self::SUCCESS;
    }
}
