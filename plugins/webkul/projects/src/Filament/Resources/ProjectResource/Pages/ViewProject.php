<?php

namespace Webkul\Project\Filament\Resources\ProjectResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Webkul\Chatter\Filament\Actions\ChatterAction;
use Webkul\PluginManager\Models\Plugin;
use Webkul\Project\Actions\CreateBranchOpeningProject;
use Webkul\Project\Filament\Resources\ProjectResource;
use Webkul\Project\Models\Project;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Models\PurchaseOrder;
use Webkul\Security\Models\User;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ChatterAction::make()
                ->resource(static::$resource)
                ->activityPlans($this->getRecord()->activityPlans()),
            Action::make('linkOpeningPurchaseOrder')
                ->label(__('projects::branch-opening.link-purchase'))
                ->authorize(fn (Project $record): bool => $this->canLinkPurchaseOrder($record))
                ->visible(fn (Project $record): bool => $this->canLinkPurchaseOrder($record))
                ->schema([
                    Select::make('purchase_order_id')->required()->searchable()
                        ->label(__('projects::branch-opening.purchase-order'))
                        ->getSearchResultsUsing(fn (string $search, Project $record): array => PurchaseOrder::query()
                            ->where('company_id', $record->company_id)->whereIn('state', [OrderState::PURCHASE, OrderState::DONE])
                            ->where('name', 'like', '%'.$search.'%')->latest('id')->limit(30)->pluck('name', 'id')->all())
                        ->getOptionLabelUsing(fn ($value, Project $record): ?string => PurchaseOrder::query()
                            ->where('company_id', $record->company_id)->whereKey($value)->value('name')),
                ])
                ->action(function (Project $record, array $data): void {
                    DB::transaction(function () use ($record, $data): void {
                        $project = Project::query()->lockForUpdate()->findOrFail($record->getKey());
                        abort_unless($this->canLinkPurchaseOrder($project), 403);
                        $order = PurchaseOrder::query()->where('company_id', $project->company_id)
                            ->whereIn('state', [OrderState::PURCHASE, OrderState::DONE])
                            ->lockForUpdate()->findOrFail($data['purchase_order_id']);
                        Gate::authorize('view', $order);
                        Gate::authorize('update', $order);
                        $linkedProjectId = DB::table('projects_opening_purchase_orders')
                            ->where('purchase_order_id', $order->getKey())->value('project_id');
                        if ($linkedProjectId !== null && (int) $linkedProjectId !== (int) $project->getKey()) {
                            throw ValidationException::withMessages(['purchase_order_id' => __('projects::branch-opening.already-linked')]);
                        }
                        $project->openingPurchaseOrders()->syncWithoutDetaching([$order->getKey()]);
                    }, 3);
                }),
            DeleteAction::make()
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title(__('projects::filament/resources/project/pages/view-project.header-actions.delete.notification.title'))
                        ->body(__('projects::filament/resources/project/pages/view-project.header-actions.delete.notification.body')),
                ),
        ];
    }

    private function canLinkPurchaseOrder(Project $project): bool
    {
        $user = auth()->user();

        return $user instanceof User && $project->company_id !== null
            && $project->template_key === CreateBranchOpeningProject::TEMPLATE
            && Schema::hasTable('projects_opening_purchase_orders')
            && in_array('purchases', Plugin::enabledNames(), true)
            && ProjectResource::canEdit($project) && Gate::allows('viewAny', PurchaseOrder::class)
            && ($user->is_default || $user->allowedCompanies()->whereKey($project->company_id)->exists());
    }
}
