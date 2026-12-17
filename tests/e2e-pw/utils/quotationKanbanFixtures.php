<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Facades\DB;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Models\Order;
use Webkul\Security\Models\User;

require __DIR__.'/../../../vendor/autoload.php';

$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[, $operation, $batch] = $argv;
$database = DB::connection()->getDatabaseName();

if ($database !== 'aureus_testing' && ! (getenv('GITHUB_ACTIONS') === 'true' && $database === 'aureuserp')) {
    throw new RuntimeException('Quotation fixtures require the disposable Playwright database.');
}

if (! preg_match('/^e2e-kanban-[a-f0-9]{16}$/', $batch)) {
    throw new RuntimeException('Invalid quotation fixture batch.');
}

DB::transaction(function () use ($operation, $batch): void {
    if ($operation === 'delete') {
        Order::withoutGlobalScopes()->where('client_order_ref', 'like', $batch.'-%')->forceDelete();

        return;
    }

    if ($operation !== 'create') {
        throw new RuntimeException('Invalid quotation fixture operation.');
    }

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $company = $admin->defaultCompany;
    $partnerId = $company->partner_id;

    Order::withoutEvents(function () use ($admin, $batch, $company, $partnerId): void {
        foreach ([OrderState::DRAFT, OrderState::SENT] as $state) {
            Order::factory()->count(45)->sequence(function (Sequence $sequence) use ($admin, $batch, $company, $partnerId, $state): array {
                $reference = $batch.'-'.$state->value.'-'.$sequence->index;

                return [
                    'name'                => $reference,
                    'client_order_ref'    => $reference,
                    'date_order'          => today()->toDateString(),
                    'state'               => $state,
                    'user_id'             => $admin->id,
                    'creator_id'          => $admin->id,
                    'company_id'          => $company->id,
                    'currency_id'         => $company->currency_id,
                    'partner_id'          => $partnerId,
                    'partner_invoice_id'  => $partnerId,
                    'partner_shipping_id' => $partnerId,
                ];
            })->create();
        }
    });
});
