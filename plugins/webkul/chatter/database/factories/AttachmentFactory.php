<?php

namespace Webkul\Chatter\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Chatter\Models\Attachment;
use Webkul\Chatter\Models\Message;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;

/**
 * @extends Factory<Attachment>
 */
class AttachmentFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = Attachment::class;

    public function definition(): array
    {
        return [
            'name'               => fake()->words(2, true).'.pdf',
            'original_file_name' => fake()->words(2, true).'.pdf',
            'file_path'          => 'attachments/'.fake()->uuid().'.pdf',
            'file_size'          => fake()->numberBetween(1000, 5000000),
            'mime_type'          => 'application/pdf',
            'messageable'        => null,

            // Relationships
            'message_id' => Message::factory(),
            'creator_id' => User::query()->value('id') ?? User::factory(),
        ];
    }

    public function image(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name'               => fake()->words(2, true).'.jpg',
            'original_file_name' => fake()->words(2, true).'.jpg',
            'file_path'          => 'attachments/'.fake()->uuid().'.jpg',
            'mime_type'          => 'image/jpeg',
        ]);
    }

    public function withMessageable(): static
    {
        return $this->state(fn (array $attributes): array => [
            'messageable' => fake()->sentence(),
        ]);
    }
}
