<x-filament-panels::page>
    {{ $this->table }}

    <div
        wire:ignore
        x-data="{ token: '', expires: '', copied: false }"
        x-on:filament-content-mcp-token-issued.window="
            token = $event.detail.token;
            expires = $event.detail.expires;
            copied = false;
            $dispatch('open-modal', { id: 'filament-content-mcp-issued-token' })
        "
        x-on:modal-closed.window="
            if ($event.detail.id === 'filament-content-mcp-issued-token') {
                token = '';
                expires = '';
                copied = false
            }
        "
    >
        <x-filament::modal id="filament-content-mcp-issued-token" heading="Copy your bearer token" :close-by-clicking-away="false">
            <x-slot name="description">
                Save this token now. Filament Content shows it only once.
            </x-slot>

            <code style="display: block; overflow-wrap: anywhere; user-select: all" x-text="token"></code>
            <p style="margin-top: 1rem">Expires <span x-text="expires"></span></p>

            <x-slot name="footerActions">
                <x-filament::button
                    type="button"
                    x-on:click="navigator.clipboard.writeText(token).then(() => copied = true)"
                >
                    <span x-text="copied ? 'Copied' : 'Copy token'"></span>
                </x-filament::button>
                <x-filament::button
                    color="gray"
                    type="button"
                    x-on:click="$dispatch('close-modal', { id: 'filament-content-mcp-issued-token' })"
                >
                    Done
                </x-filament::button>
            </x-slot>
        </x-filament::modal>
    </div>
</x-filament-panels::page>
