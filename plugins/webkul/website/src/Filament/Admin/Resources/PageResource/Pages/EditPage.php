<?php

namespace Webkul\Website\Filament\Admin\Resources\PageResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use Webkul\Support\Filament\Concerns\TranslatableEditRecord;
use Webkul\Website\Filament\Admin\Resources\PageResource;
use Webkul\Website\Models\Page;

class EditPage extends EditRecord
{
    use TranslatableEditRecord;

    protected static string $resource = PageResource::class;

    protected function getSavedNotification(): Notification
    {
        return Notification::make()
            ->success()
            ->title(__('website::filament/admin/resources/page/pages/edit-record.notification.title'))
            ->body(__('website::filament/admin/resources/page/pages/edit-record.notification.body'));
    }

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make(),
            Action::make('publish')
                ->label(__('website::filament/admin/resources/page/pages/edit-record.header-actions.publish.label'))
                ->icon('heroicon-o-check-circle')
                ->action(function (Page $record): void {
                    $record->update([
                        'published_at' => now(),
                        'is_published' => true,
                    ]);

                    Notification::make()
                        ->success()
                        ->title(__('website::filament/admin/resources/page/pages/edit-record.header-actions.publish.notification.title'))
                        ->body(__('website::filament/admin/resources/page/pages/edit-record.header-actions.publish.notification.body'))
                        ->send();
                })
                ->visible(fn (Page $record) => ! $record->is_published),
            Action::make('draft')
                ->label(__('website::filament/admin/resources/page/pages/edit-record.header-actions.draft.label'))
                ->icon('heroicon-o-archive-box')
                ->action(function (Page $record): void {
                    $record->update([
                        'is_published' => false,
                        'published_at' => null,
                    ]);

                    Notification::make()
                        ->success()
                        ->title(__('website::filament/admin/resources/page/pages/edit-record.header-actions.draft.notification.title'))
                        ->body(__('website::filament/admin/resources/page/pages/edit-record.header-actions.draft.notification.body'))
                        ->send();
                })
                ->visible(fn (Page $record) => $record->is_published),
            DeleteAction::make()
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title(__('website::filament/admin/resources/page/pages/edit-record.header-actions.delete.notification.title'))
                        ->body(__('website::filament/admin/resources/page/pages/edit-record.header-actions.delete.notification.body')),
                ),
        ];
    }
}
