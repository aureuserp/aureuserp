<?php

namespace Webkul\Maintenance\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Maintenance\Models\Equipment;
use Webkul\Maintenance\Models\EquipmentCategory;
use Webkul\Maintenance\Models\Team;
use Webkul\Partner\Models\Partner;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = Equipment::class;

    public function definition(): array
    {
        return [
            'partner_ref'             => strtoupper(fake()->bothify('EQ-####')),
            'location'                => null,
            'model'                   => null,
            'serial_no'               => null,
            'effective_date'          => fake()->date(),
            'warranty_date'           => null,
            'assigned_at'             => null,
            'scraped_at'              => null,
            'name'                    => fake()->words(3, true),
            'note'                    => null,
            'cost'                    => null,
            'maintenance_count'       => 0,
            'maintenance_open_count'  => 0,
            'expected_mtbf'           => null,
            'category_id'             => null,
            'partner_id'              => null,
            'owner_user_id'           => null,
            'maintenance_team_id'     => null,
            'technician_user_id'      => null,
            'creator_id'              => User::query()->value('id') ?? User::factory(),
        ];
    }

    public function withCategory(): static
    {
        return $this->state(fn (array $attributes): array => [
            'category_id' => EquipmentCategory::factory(),
        ]);
    }

    public function withPartner(): static
    {
        return $this->state(fn (array $attributes): array => [
            'partner_id' => Partner::query()->value('id') ?? Partner::factory(),
        ]);
    }

    public function withOwner(): static
    {
        return $this->state(fn (array $attributes): array => [
            'owner_user_id' => User::query()->value('id') ?? User::factory(),
        ]);
    }

    public function withTeam(): static
    {
        return $this->state(fn (array $attributes): array => [
            'maintenance_team_id' => Team::factory(),
        ]);
    }

    public function withTechnician(): static
    {
        return $this->state(fn (array $attributes): array => [
            'technician_user_id' => User::query()->value('id') ?? User::factory(),
        ]);
    }

    public function withWarranty(): static
    {
        return $this->state(fn (array $attributes): array => [
            'warranty_date' => now()->addYear(),
        ]);
    }

    public function assigned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'assigned_at' => now(),
        ]);
    }

    public function scraped(): static
    {
        return $this->state(fn (array $attributes): array => [
            'scraped_at' => now(),
        ]);
    }

    public function withCost(): static
    {
        return $this->state(fn (array $attributes): array => [
            'cost' => fake()->randomFloat(2, 100, 10000),
        ]);
    }
}
