<?php

namespace Xentixar\FilamentContent\Mcp;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class TokenManager
{
    public const READ = 'filament-content:read';

    public const WRITE = 'filament-content:write';

    public static function enabled(string $channel): bool
    {
        return config('filament-content.modules.mcp', false)
            && config("filament-content.mcp.tokens.{$channel}", false)
            && ! config('filament-content.mcp.oauth', false)
            && class_exists(Sanctum::class)
            && config('auth.guards.'.self::guard().'.driver') === 'sanctum';
    }

    private static function guard(): string
    {
        return config('filament-content.mcp.guard') ?: 'sanctum';
    }

    public static function allowsWriteMode(Authenticatable $user, bool $write): bool
    {
        if (! $write || ! method_exists($user, 'currentAccessToken')) {
            return true;
        }

        $token = $user->currentAccessToken();

        return ! $token instanceof PersonalAccessToken
            || self::canWrite($token);
    }

    public static function canWrite(PersonalAccessToken $token): bool
    {
        return in_array(self::WRITE, $token->abilities ?? [], true);
    }

    /** @return array<string, string> */
    public function expirationOptions(): array
    {
        $options = [];

        foreach (TokenExpiration::cases() as $expiration) {
            if (in_array($expiration->value, config('filament-content.mcp.tokens.allowed_expirations', ['1m', '3m', '12m', 'never']), true)) {
                $options[$expiration->value] = $expiration->label();
            }
        }

        return $options;
    }

    public function defaultExpiration(): string
    {
        return (string) config('filament-content.mcp.tokens.default_expiration', '1m');
    }

    /** @return Builder<PersonalAccessToken> */
    public function query(): Builder
    {
        $model = Sanctum::$personalAccessTokenModel;

        return $model::query()->whereJsonContains('abilities', self::READ);
    }

    public function ownerProvider(): ?UserProvider
    {
        $provider = config('auth.guards.'.self::guard().'.provider') ?: config('auth.guards.'.config('auth.defaults.guard').'.provider');

        return Auth::createUserProvider($provider);
    }

    public function findOwner(string $ownerId): ?Authenticatable
    {
        try {
            return $this->ownerProvider()?->retrieveById($ownerId);
        } catch (QueryException $exception) {
            if ($exception->getCode() === '22P02') {
                return null;
            }

            throw $exception;
        }
    }

    /** @return array<int|string, string> */
    public function searchOwners(string $search): array
    {
        $provider = $this->ownerProvider();

        if (! $provider instanceof EloquentUserProvider) {
            return [];
        }

        $model = $provider->createModel();
        $columns = array_intersect(['name', 'email', 'username'], $model->getConnection()->getSchemaBuilder()->getColumnListing($model->getTable()));

        if ($columns === []) {
            return [];
        }

        return $model->newQuery()
            ->where(function (Builder $query) use ($columns, $search): void {
                foreach ($columns as $column) {
                    $query->orWhereLike($column, '%'.$search.'%');
                }
            })
            ->orderBy(reset($columns))
            ->limit(25)
            ->get()
            ->mapWithKeys(function (Model $owner) use ($model): array {
                $id = (string) $owner->getAttribute($model->getAuthIdentifierName());

                return [$id => $this->ownerLabel($owner) ?? $id];
            })
            ->all();
    }

    public function ownerLabel(?Model $owner): ?string
    {
        $name = $owner?->getAttribute('name') ?: $owner?->getAttribute('username');
        $email = $owner?->getAttribute('email');

        if (filled($name) && filled($email) && $name !== $email) {
            return "{$name} ({$email})";
        }

        return $name ?: $email;
    }

    public function issue(string $ownerId, string $name, string $expiration, bool $write): NewAccessToken
    {
        $name = trim($name);
        Validator::validate(compact('name', 'expiration'), [
            'name' => ['required', 'string', 'max:255'],
            'expiration' => ['required', Rule::in(array_keys($this->expirationOptions()))],
        ]);

        $owner = $this->findOwner($ownerId);

        if ($owner === null || ! method_exists($owner, 'createToken')) {
            throw ValidationException::withMessages(['owner' => 'Choose a user who supports Sanctum tokens.']);
        }

        $abilities = $write ? [self::READ, self::WRITE] : [self::READ];

        return $owner->createToken($name, $abilities, TokenExpiration::from($expiration)->expiresAt());
    }

    public function effectiveExpiration(PersonalAccessToken $token): ?Carbon
    {
        $expiresAt = $token->getAttribute('expires_at');
        $createdAt = $token->getAttribute('created_at');
        $maxAge = (int) config('sanctum.expiration', 0);

        if ($maxAge <= 0 || $createdAt === null) {
            return $expiresAt;
        }

        $limit = $createdAt->copy()->addMinutes($maxAge);

        return $expiresAt === null || $limit->lt($expiresAt) ? $limit : $expiresAt;
    }

    public function revoke(string $id): bool
    {
        try {
            return $this->query()->whereKey($id)->delete() > 0;
        } catch (QueryException $exception) {
            if ($exception->getCode() === '22P02') {
                return false;
            }

            throw $exception;
        }
    }
}
