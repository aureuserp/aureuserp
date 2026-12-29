<?php

namespace Webkul\Support\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;
use Webkul\Support\Models\UtmCampaign;
use Webkul\Support\Models\UtmStage;

class UtmCampaignFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = UtmCampaign::class;

    public function definition(): array
    {
        return [
            'user_id'          => User::query()->value('id') ?? User::factory(),
            'stage_id'         => UtmStage::factory(),
            'color'            => fake()->numberBetween(1, 10),
            'creator_id'       => User::query()->value('id') ?? User::factory(),
            'name'             => fake()->words(2, true),
            'title'            => fake()->sentence(4),
            'is_active'        => true,
            'is_auto_campaign' => false,
        ];
    }

    public function autoCampaign(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_auto_campaign' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
