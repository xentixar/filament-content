<?php

namespace Xentixar\FilamentContent\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Xentixar\FilamentContent\Filament\Resources\Concerns\UsesAdminPanelNavigation;
use Xentixar\FilamentContent\Mcp\TokenManager;

class McpTokens extends Page implements HasTable
{
    use InteractsWithTable;
    use UsesAdminPanelNavigation;

    protected static ?string $slug = 'mcp-tokens';

    protected static ?string $title = 'MCP tokens';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected string $view = 'filament-content::filament.mcp-tokens';

    public static function canAccess(): bool
    {
        return TokenManager::enabled('dashboard')
            && ($user = Filament::auth()->user()) !== null
            && Gate::forUser($user)->allows('filament-content.mcp.manage-tokens');
    }

    public function table(Table $table): Table
    {
        $tokens = app(TokenManager::class);

        return $table
            ->query(fn () => $tokens->query()->with('tokenable'))
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('No MCP tokens')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('owner')
                    ->label('Owner')
                    ->state(fn (PersonalAccessToken $record): string => $tokens->ownerLabel($record->tokenable)
                        ?? ($record->tokenable === null ? 'Deleted user' : 'Unnamed user')),
                TextColumn::make('access')
                    ->state(fn (PersonalAccessToken $record): string => $record->can(TokenManager::WRITE) ? 'Read and write' : 'Read'),
                TextColumn::make('effective_expiration')
                    ->label('Expires')
                    ->state(fn (PersonalAccessToken $record): string => $tokens->effectiveExpiration($record)?->toDayDateTimeString() ?? 'Never'),
                TextColumn::make('status')
                    ->state(fn (PersonalAccessToken $record): string => $tokens->effectiveExpiration($record)?->isPast() ? 'Expired' : 'Active')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Expired' ? 'gray' : 'success'),
                TextColumn::make('last_used_at')->dateTime()->placeholder('Never'),
            ])
            ->recordActions([
                Action::make('revoke')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation()
                    ->modalDescription('Any client using this token will lose access immediately.')
                    ->action(function (PersonalAccessToken $record) use ($tokens): void {
                        abort_unless(static::canAccess(), 403);
                        $tokens->revoke((string) $record->getKey());
                        Notification::make()->title('MCP token revoked')->success()->send();
                    }),
            ]);
    }

    protected function getHeaderActions(): array
    {
        $tokens = app(TokenManager::class);
        $maxAge = (int) config('sanctum.expiration', 0);

        return [
            Action::make('createToken')
                ->label('Create token')
                ->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    $this->ownerField($tokens),
                    Select::make('expiration')
                        ->label('Expires after')
                        ->options($tokens->expirationOptions())
                        ->default($tokens->defaultExpiration())
                        ->helperText($maxAge > 0 ? "Sanctum limits token lifetime to {$maxAge} minutes." : null)
                        ->required(),
                    Toggle::make('write')->label('Allow writes'),
                ])
                ->action(function (array $data, Action $action) use ($tokens): void {
                    abort_unless(static::canAccess(), 403);

                    try {
                        $issued = $tokens->issue($data['owner'], $data['name'], $data['expiration'], (bool) ($data['write'] ?? false));
                    } catch (ValidationException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                        $action->halt();

                        return;
                    }

                    $this->dispatch('filament-content-mcp-token-issued',
                        token: $issued->plainTextToken,
                        expires: $tokens->effectiveExpiration($issued->accessToken)?->toDayDateTimeString() ?? 'Never',
                    );
                }),
        ];
    }

    private function ownerField(TokenManager $tokens): Select|TextInput
    {
        if (! $tokens->ownerProvider() instanceof EloquentUserProvider) {
            return TextInput::make('owner')->label('Owner user ID')->required()->maxLength(255);
        }

        return Select::make('owner')
            ->label('Owner')
            ->searchable()
            ->getSearchResultsUsing(fn (string $search): array => $tokens->searchOwners($search))
            ->getOptionLabelUsing(function (string $value) use ($tokens): ?string {
                $owner = $tokens->findOwner($value);

                return $owner instanceof Model ? ($tokens->ownerLabel($owner) ?? $value) : null;
            })
            ->default(function () use ($tokens): ?string {
                $user = Filament::auth()->user();

                if ($user === null) {
                    return null;
                }

                $id = (string) $user->getAuthIdentifier();
                $owner = $tokens->findOwner($id);

                return $owner !== null && $owner::class === $user::class ? $id : null;
            })
            ->required();
    }
}
