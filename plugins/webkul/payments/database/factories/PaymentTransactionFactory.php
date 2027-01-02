<?php

namespace Webkul\Payment\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Account\Models\BankStatement;
use Webkul\Account\Models\Journal;
use Webkul\Account\Models\Move;
use Webkul\Partner\Models\Partner;
use Webkul\Payment\Models\PaymentTransaction;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\Concerns\HasCompanyDefault;
use Webkul\Support\Models\Currency;

/**
 * @extends Factory<\App\Models\PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    use HasCompanyDefault;

    protected $model = PaymentTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomFloat(4, 10, 5000);

        return [
            'sort'                => 0,
            'move_id'             => Move::factory(),
            'journal_id'          => Journal::factory(),
            'statement_id'        => null,
            'partner_id'          => null,
            'currency_id'         => Currency::factory(),
            'foreign_currency_id' => null,
            'creator_id'          => User::query()->value('id') ?? User::factory(),
            'account_number'      => fake()->numerify('############'),
            'partner_name'        => null,
            'transaction_type'    => fake()->randomElement(['debit', 'credit']),
            'payment_reference'   => fake()->numerify('PAY-#####'),
            'internal_index'      => fake()->numerify('###'),
            'transaction_details' => [
                'method' => 'card',
                'status' => 'completed',
            ],
            'amount'          => $amount,
            'amount_currency' => $amount,
            'amount_residual' => $amount,
            'is_reconciled'   => false,
        ];
    }

    public function withStatement(): static
    {
        return $this->state(fn (array $attributes): array => [
            'statement_id' => BankStatement::factory(),
        ]);
    }

    public function withPartner(): static
    {
        return $this->state(fn (array $attributes): array => [
            'partner_id'   => Partner::query()->value('id') ?? Partner::factory(),
            'partner_name' => fake()->company(),
        ]);
    }

    public function reconciled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_reconciled'   => true,
            'amount_residual' => 0,
        ]);
    }
}
