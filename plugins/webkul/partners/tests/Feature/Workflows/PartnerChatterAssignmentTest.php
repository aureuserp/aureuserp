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

it('records a contact user change without sending an assignment notification', function () {
    [$previousUser, $user] = User::factory()->count(2)->create()->all();
    $partner = Partner::factory()->for($previousUser, 'user')->create()->fresh();
    $partner->update(['user_id' => $user->id]);

    $message = $partner->messages()->where('event', 'updated')->sole();
    $label = $partner->getLogAttributeLabels()['user.name'];

    expect($message->properties[$label])
        ->old_value->toBe($previousUser->name)
        ->new_value->toBe($user->name);

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertNotSentTo($user, ChatterDatabaseNotification::class, fn (ChatterDatabaseNotification $notification): bool => $notification->icon === 'heroicon-o-user-plus');
});

it('does not treat an employee user as responsible for the employee contact', function () {
    $user = User::factory()->create();
    $employee = Employee::factory()->for($user)->create();
    $message = $employee->partner->messages()->where('event', 'created')->sole();

    app(ChatterNotificationService::class)->notifyFollowers($message);

    Notification::assertNotSentTo($user, ChatterDatabaseNotification::class, fn (ChatterDatabaseNotification $notification): bool => $notification->icon === 'heroicon-o-user-plus');
});
