<?php

namespace Webkul\Chatter\Filament\Actions\Chatter;

use Exception;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Webkul\Chatter\Support\ChatterMentions;

class LogAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'log.action';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->color('gray')
            ->outlined()
            ->mountUsing(function (Schema $schema): void {
                $schema->fill();
            })
            ->schema(
                fn ($form) => $form->schema([
                    Group::make([
                        Actions::make([
                            Action::make('add_subject')
                                ->label(function ($get) {
                                    return $get('showSubject') ? __('chatter::filament/resources/actions/chatter/log-action.setup.form.fields.hide-subject') : __('chatter::filament/resources/actions/chatter/log-action.setup.form.fields.add-subject');
                                })
                                ->action(function ($set, $get): void {
                                    if ($get('showSubject')) {
                                        $set('showSubject', false);

                                        return;
                                    }

                                    $set('showSubject', true);
                                })
                                ->link()
                                ->size('sm')
                                ->icon(fn (Get $get) => ! $get('showSubject') ? 'heroicon-s-plus' : 'heroicon-s-minus'),
                        ])
                            ->columnSpan('full')
                            ->alignRight(),
                    ]),
                    TextInput::make('subject')
                        ->placeholder(__('chatter::filament/resources/actions/chatter/log-action.setup.form.fields.subject'))
                        ->live()
                        ->visible(fn ($get) => $get('showSubject'))
                        ->columnSpanFull(),
                    RichEditor::make('body')
                        ->hiddenLabel()
                        ->mentions([ChatterMentions::provider()])
                        ->placeholder(__('chatter::filament/resources/actions/chatter/log-action.setup.form.fields.write-message-here'))
                        ->required()
                        ->fileAttachmentsDirectory('log-attachments')
                        ->columnSpanFull(),
                    FileUpload::make('attachments')
                        ->hiddenLabel()
                        ->multiple()
                        ->directory('log-attachments')
                        ->disk('public')
                        ->visibility('public')
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

                            return Str::random(16).'-'.($name ?: 'file').'.'.($file->guessExtension() ?: 'bin');
                        })
                        ->previewable(true)
                        ->panelLayout('grid')
                        ->imagePreviewHeight('100')
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                            'image/bmp',
                            'image/webp',
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'text/plain',
                        ])
                        ->maxSize(10240)
                        ->helperText(__('chatter::filament/resources/actions/chatter/log-action.setup.form.fields.attachments-helper-text'))
                        ->columnSpanFull(),
                    Hidden::make('type')
                        ->default('note'),
                ])
                    ->columns(1)
            )
            ->action(function (array $data, ?Model $record = null): void {
                try {
                    $user = Filament::auth()->user() ?? Auth::user();

                    $data['name'] = $record->name;
                    $data['causer_type'] = $user->getMorphClass();
                    $data['causer_id'] = $user->id;
                    $data['is_internal'] = true;

                    $message = $record->addMessage($data, $user->id);

                    if (! empty($data['attachments'])) {
                        $record->addAttachments(
                            $data['attachments'],
                            ['message_id' => $message->id],
                        );
                    }

                    Notification::make()
                        ->success()
                        ->title(__('chatter::filament/resources/actions/chatter/log-action.setup.actions.notification.success.title'))
                        ->body(__('chatter::filament/resources/actions/chatter/log-action.setup.actions.notification.success.body'))
                        ->send();
                } catch (Exception $e) {
                    report($e);
                    Notification::make()
                        ->danger()
                        ->title(__('chatter::filament/resources/actions/chatter/log-action.setup.actions.notification.error.title'))
                        ->body(__('chatter::filament/resources/actions/chatter/log-action.setup.actions.notification.error.body'))
                        ->send();
                }
            })
            ->label(__('chatter::filament/resources/actions/chatter/log-action.setup.title'))
            ->icon('heroicon-o-chat-bubble-oval-left')
            ->modalIcon('heroicon-o-chat-bubble-oval-left')
            ->extraModalWindowAttributes(['class' => 'fi-chatter-modal'])
            ->modalSubmitAction(function ($action): void {
                $action->label(__('chatter::filament/resources/actions/chatter/log-action.setup.submit-title'));

                $action->icon('heroicon-m-paper-airplane');
            })
            ->after(function ($livewire): void {
                if (method_exists($livewire, 'dispatch')) {
                    $livewire->dispatch('chatter.refresh');
                }
            })
            ->slideOver(false);
    }
}
