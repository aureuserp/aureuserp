<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\RecipeResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\RecipeResource;

class ManageRecipes extends ManageRecords
{
    protected static string $resource = RecipeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
