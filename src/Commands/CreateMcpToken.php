<?php

namespace Xentixar\FilamentContent\Commands;

use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Xentixar\FilamentContent\Mcp\TokenManager;

class CreateMcpToken extends Command
{
    protected $signature = 'filament-content:mcp-token:create
        {user : ID of the user who will own the token}
        {name : Token name}
        {--expires= : Expiration (1m, 3m, 12m, or never)}
        {--write : Grant read and write access}
        {--plain : Print only the bearer token}';

    protected $description = 'Create a Sanctum bearer token for Filament Content MCP';

    public function handle(TokenManager $tokens): int
    {
        $owner = $this->argument('user');
        $name = $this->argument('name');
        $expiration = $this->option('expires') ?? $tokens->defaultExpiration();

        if ((! is_int($owner) && ! is_string($owner)) || ! is_string($name) || ! is_string($expiration)) {
            $this->error('Provide a user ID, a token name, and a valid expiration.');

            return self::FAILURE;
        }

        try {
            $issued = $tokens->issue(
                (string) $owner,
                $name,
                $expiration,
                (bool) $this->option('write'),
            );
        } catch (ValidationException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        if (! $this->option('plain')) {
            $expiration = $tokens->effectiveExpiration($issued->accessToken)?->toIso8601String() ?? 'Never';
            $this->info("Token {$issued->accessToken->getKey()} created. Effective expiry: {$expiration}.");
            $this->line('Copy this token now. It will only be shown once.');
        }

        $this->line(OutputFormatter::escape($issued->plainTextToken));

        return self::SUCCESS;
    }
}
