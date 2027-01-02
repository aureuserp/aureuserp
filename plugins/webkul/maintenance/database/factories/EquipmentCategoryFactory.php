<?php

namespace Webkul\Maintenance\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Maintenance\Models\EquipmentCategory;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;

/**
 * @extends Factory<EquipmentCategory>
 */
class EquipmentCategoryFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = EquipmentCategory::class;

    public function definition(): array
    {
        return [
            'name'               => fake()->words(2, true),
            'note'               => null,
            'creator_id'         => User::query()->value('id') ?? User::factory(),
            'technician_user_id' => null,
        ];
    }

    public function withNote(): static
    {
        return $this->state(fn (array $attributes): array => [
            'note' => fake()->sentence(),
        ]);
    }

    public function withTechnician(): static
    {
        return $this->state(fn (array $attributes): array => [
            'technician_user_id' => User::query()->value('id') ?? User::factory(),
        ]);
    }
}
