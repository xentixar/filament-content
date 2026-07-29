<?php

namespace Xentixar\FilamentContent\Editor;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\EditorCommand;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Illuminate\Support\Str;
use Livewire\Component;

class AttachFilesWithCaptionAction
{
    public static function make(): Action
    {
        return Action::make('attachFiles')
            ->label(__('filament-forms::components.rich_editor.actions.attach_files.label'))
            ->modalHeading(__('filament-forms::components.rich_editor.actions.attach_files.modal.heading'))
            ->modalWidth(Width::Large)
            ->fillForm(fn (array $arguments): array => [
                'alt' => $arguments['alt'] ?? null,
                'caption' => $arguments['caption'] ?? null,
            ])
            ->schema(function (array $arguments, RichEditor $component): array {
                $fileUpload = FileUpload::make('file')
                    ->label(filled($arguments['src'] ?? null)
                        ? __('filament-forms::components.rich_editor.actions.attach_files.modal.form.file.label.existing')
                        : __('filament-forms::components.rich_editor.actions.attach_files.modal.form.file.label.new'))
                    ->maxSize($component->getFileAttachmentsMaxSize())
                    ->storeFiles(false)
                    ->required(blank($arguments['src'] ?? null))
                    ->hiddenLabel(blank($arguments['src'] ?? null));

                $types = $component->getFileAttachmentsAcceptedFileTypes();

                if ($types !== null) {
                    $fileUpload->acceptedFileTypes($types);
                }

                return [
                    $fileUpload,
                    TextInput::make('alt')
                        ->label(filled($arguments['src'] ?? null)
                            ? __('filament-forms::components.rich_editor.actions.attach_files.modal.form.alt.label.existing')
                            : __('filament-forms::components.rich_editor.actions.attach_files.modal.form.alt.label.new'))
                        ->maxLength(1000),
                    TextInput::make('caption')
                        ->label('Caption')
                        ->maxLength(255),
                ];
            })
            ->action(function (array $arguments, array $data, RichEditor $component, Component $livewire): void {
                if ($data['file'] ?? null) {
                    $id = (string) Str::orderedUuid();

                    data_set($livewire, "componentFileAttachments.{$component->getStatePath()}.{$id}", $data['file']);
                    $src = $component->getUploadedFileAttachmentTemporaryUrl($data['file']);
                }

                $imageAttributes = [
                    'alt' => $data['alt'] ?? null,
                    'caption' => $data['caption'] ?? null,
                ];

                if (filled($arguments['src'] ?? null)) {
                    if ($arguments['editorSelection']['type'] !== 'node') {
                        $arguments['editorSelection']['type'] = 'node';
                        $arguments['editorSelection']['anchor']--;

                        unset($arguments['editorSelection']['head']);
                    }

                    $component->runCommands(
                        [
                            EditorCommand::make('updateAttributes', arguments: [
                                'image',
                                [
                                    ...$imageAttributes,
                                    'id' => $id ?? $arguments['id'] ?? null,
                                    'src' => $src ?? $arguments['src'],
                                ],
                            ]),
                        ],
                        editorSelection: $arguments['editorSelection'],
                    );

                    return;
                }

                if (blank($id ?? null)) {
                    return;
                }

                if (blank($src ?? null)) {
                    return;
                }

                $component->runCommands(
                    [
                        EditorCommand::make('insertContent', arguments: [[
                            'type' => 'image',
                            'attrs' => [
                                ...$imageAttributes,
                                'id' => $id,
                                'src' => $src,
                            ],
                        ]]),
                    ],
                    editorSelection: $arguments['editorSelection'],
                );
            });
    }
}
