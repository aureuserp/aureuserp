<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\Payment;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    DB::table('plugins')->updateOrInsert(
        ['name' => 'accounts'],
        ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
    );

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    AccountHelper::actingAsAdmin();
});

it('deletes the journal entry together with its payment', function () {
    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);

    AccountHelper::productLine($invoice, AccountHelper::account('income'), 1, 500);

    AccountHelper::pay(AccountHelper::post(AccountHelper::compute($invoice)));

    $payment = Payment::query()->whereNotNull('move_id')->latest('id')->firstOrFail();
    $moveId = $payment->move_id;

    AccountFacade::resetToDraftPayment($payment);

    $payment->refresh();

    $payment->delete();

    expect(Payment::find($payment->id))->toBeNull()
        ->and(Move::find($moveId))->toBeNull();
});
