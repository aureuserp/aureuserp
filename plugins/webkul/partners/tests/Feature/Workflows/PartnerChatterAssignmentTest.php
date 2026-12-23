<?php

use Illuminate\Support\Facades\Notification;
use Webkul\Chatter\Notifications\ChatterDatabaseNotification;
use Webkul\Chatter\Services\ChatterNotificationService;
use Webkul\Employee\Models\Employee;
use Webkul\Partner\Models\Partner;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('employees');

    $this->actingAs(User::query()->firstOrFail());

    Notification::fake();
});

it('does not treat a new user as responsible for their own contact', function () {
    $user = User::factory()->create()->refresh();
    $message = $user->partner->messages()->where('event', 'created')->sole();

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertNotSentTo($user, ChatterDatabaseNotification::class, fn (ChatterDatabaseNotification $notification): bool => $notification->icon === 'heroicon-o-user-plus');
});

it('does not treat a user as responsible for their contact before the contact is linked', function () {
    $user = User::factory()->create();
    $partner = $user->partner;

    User::whereKey($user->id)->update(['partner_id' => null]);

    expect($partner->fresh()->getChatterResponsibleColumn())->toBeNull();
});

it('follows and notifies a new responsible user of a contact', function () {
    [$previousUser, $user] = User::factory()->count(2)->create()->all();
    $partner = Partner::factory()->for($previousUser, 'user')->create()->fresh();
    $partner->update(['user_id' => $user->id]);

    $message = $partner->messages()->where('event', 'updated')->sole();
    $label = $partner->getLogAttributeLabels()['user.name'];

    expect($label)->toBe(__('partners::models/partner.log-attributes.user'))
        ->and($message->properties[$label])
        ->old_value->toBe($previousUser->name)
        ->new_value->toBe($user->name)
        ->and($partner->followers()->where('partner_id', $user->partner_id)->exists())->toBeTrue();

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertSentTo($user, ChatterDatabaseNotification::class, fn (ChatterDatabaseNotification $notification): bool => $notification->icon === 'heroicon-o-user-plus');
});

it('does not treat an employee user as responsible for the employee contact', function () {
    $user = User::factory()->create();
    $employee = Employee::factory()->for($user)->create();
    $message = $employee->partner->messages()->where('event', 'created')->sole();

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertNotSentTo($user, ChatterDatabaseNotification::class, fn (ChatterDatabaseNotification $notification): bool => $notification->icon === 'heroicon-o-user-plus');
});

it('does not notify an employee about changes to their own record', function () {
    $user = User::factory()->create();
    $employee = Employee::factory()->for($user)->create()->fresh();
    $employee->update(['departure_date' => now()->toDateString()]);

    $message = $employee->messages()->where('event', 'updated')->firstOrFail();

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertNotSentTo($user, ChatterDatabaseNotification::class);
});
