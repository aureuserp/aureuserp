<?php

namespace Webkul\Inventory\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Inventory\Enums\ProcureMethod;
use Webkul\Inventory\Enums\RuleAction;
use Webkul\Inventory\Enums\RuleAuto;
use Webkul\Inventory\Models\Location;
use Webkul\Inventory\Models\OperationType;
use Webkul\Inventory\Models\Route;
use Webkul\Inventory\Models\Rule;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;

/**
 * @extends Factory<Rule>
 */
class RuleFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = Rule::class;

    public function definition(): array
    {
        return [
            'name'                     => fake()->words(2, true),
            'sort'                     => 1,
            'route_sort'               => 1,
            'delay'                    => 0,
            'group_propagation_option' => null,
            'action'                   => RuleAction::PULL,
            'procure_method'           => ProcureMethod::MAKE_TO_STOCK,
            'auto'                     => RuleAuto::TRANSPARENT,
            'push_domain'              => null,
            'location_dest_from_rule'  => false,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,

            // Relationships
            'source_location_id'      => Location::factory(),
            'destination_location_id' => Location::factory(),
            'route_id'                => Route::factory(),
            'operation_type_id'       => OperationType::factory(),
            'partner_address_id'      => null,
            'warehouse_id'            => null,
            'propagate_warehouse_id'  => null,
            'creator_id'              => User::query()->value('id') ?? User::factory(),
        ];
    }

    public function push(): static
    {
        return $this->state(fn (array $attributes): array => [
            'action' => RuleAction::PUSH,
        ]);
    }

    public function withWarehouse(): static
    {
        return $this->state(fn (array $attributes): array => [
            'warehouse_id' => Warehouse::factory(),
        ]);
    }
}
