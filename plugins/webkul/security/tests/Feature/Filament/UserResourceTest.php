<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Filament\Resources\UserResource\Pages\CreateUser;
use Webkul\Security\Filament\Resources\UserResource\Pages\EditUser;
use Webkul\Security\Filament\Resources\UserResource\Pages\ListUsers;
use Webkul\Security\Livewire\AcceptInvitation;
use Webkul\Security\Models\Invitation;
use Webkul\Security\Models\Role;
use Webkul\Security\Models\User;
use Webkul\Security\Settings\UserSettings;
use Webkul\Support\Models\Company;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

afterEach(fn () => Model::preventSilentlyDiscardingAttributes(false));

function userManagerPermissions(): array
{
    return ['view_any_security_user', 'view_security_user', 'create_security_user', 'update_security_user'];
}

function roleWithPermissions(string $name, array $permissions): Role
{
    $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);

    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
    }

    return $role->syncPermissions($permissions);
}

function userWithRoles(array $roles = []): User
{
    $company = Company::query()->orderBy('id')->firstOrFail();

    $user = User::factory()->create(['default_company_id' => $company->id]);
    $user->allowedCompanies()->sync([$company->id]);
    $user->syncRoles($roles);

    return $user;
}

function newUserFormData(array $roleIds, string $email): array
{
    $company = Company::query()->orderBy('id')->firstOrFail();

    return [
        'name'                  => 'Role Rules User',
        'email'                 => $email,
        'password'              => 'Strict-pass-123',
        'password_confirmation' => 'Strict-pass-123',
        'roles'                 => $roleIds,
        'resource_permission'   => PermissionType::GLOBAL->value,
        'allowed_companies'     => [$company->id],
        'default_company_id'    => $company->id,
    ];
}

it('creates a user with a confirmed password through the create form with strict model writes', function () {
    FilamentHelper::actingAs(['view_any_security_user', 'create_security_user']);

    $company = Company::query()->orderBy('id')->firstOrFail();

    $role = Role::create([
        'name'       => 'strict-model-writes-role',
        'guard_name' => 'web',
    ]);

    Model::preventSilentlyDiscardingAttributes();

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name'                  => 'Strict Writes User',
            'email'                 => 'strict-writes-user@example.com',
            'password'              => 'Strict-pass-123',
            'password_confirmation' => 'Strict-pass-123',
            'roles'                 => [$role->id],
            'resource_permission'   => PermissionType::GLOBAL->value,
            'allowed_companies'     => [$company->id],
            'default_company_id'    => $company->id,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::query()->where('email', 'strict-writes-user@example.com')->firstOrFail();

    expect(Hash::check('Strict-pass-123', $user->password))->toBeTrue()
        ->and($user->roles->pluck('id')->all())->toBe([$role->id]);
});

it('still rejects a password confirmation that does not match', function () {
    FilamentHelper::actingAs(['view_any_security_user', 'create_security_user']);

    $company = Company::query()->orderBy('id')->firstOrFail();

    $role = Role::create([
        'name'       => 'strict-model-writes-mismatch-role',
        'guard_name' => 'web',
    ]);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name'                  => 'Mismatched User',
            'email'                 => 'strict-writes-mismatch@example.com',
            'password'              => 'Strict-pass-123',
            'password_confirmation' => 'Another-pass-456',
            'roles'                 => [$role->id],
            'resource_permission'   => PermissionType::GLOBAL->value,
            'allowed_companies'     => [$company->id],
            'default_company_id'    => $company->id,
        ])
        ->call('create')
        ->assertHasFormErrors(['password_confirmation' => 'same']);

    expect(User::query()->where('email', 'strict-writes-mismatch@example.com')->exists())->toBeFalse();
});

it('refuses a user who only manages users from editing an administrator', function () {
    FilamentHelper::actingAs(['view_any_security_user', 'view_security_user', 'update_security_user']);

    $admin = User::withoutEvents(fn (): User => User::factory()->create());
    $admin->assignRole(Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']));

    Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])->assertForbidden();
});

it('refuses a user who only manages users from deleting or restoring an administrator', function () {
    $manager = FilamentHelper::actingAs(['delete_security_user', 'restore_security_user', 'force_delete_security_user']);

    $admin = User::withoutEvents(fn (): User => User::factory()->create());
    $admin->assignRole(Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']));

    expect($manager->can('delete', $admin))->toBeFalse()
        ->and($manager->can('restore', $admin))->toBeFalse()
        ->and($manager->can('forceDelete', $admin))->toBeFalse();
});

it('locks the roles field on the own record and ignores a forged roles payload', function () {
    $user = FilamentHelper::actingAs(userManagerPermissions());
    $managerRole = roleWithPermissions('QA User Manager', userManagerPermissions());
    $user->assignRole($managerRole);

    $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

    Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
        ->assertFormFieldIsDisabled('roles')
        ->set('data.roles', [$managerRole->id, $admin->id])
        ->call('save');

    expect($user->fresh()->hasRole('Admin'))->toBeFalse();
});

it('refuses to let a user who only manages users grant the admin role to another user', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $target = userWithRoles([roleWithPermissions('Viewer', ['view_any_security_user'])]);
    $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['roles' => [...$target->roles->modelKeys(), $admin->id]])
        ->call('save')
        ->assertHasFormErrors(['roles']);

    expect($target->fresh()->hasRole('Admin'))->toBeFalse();
});

it('refuses a role that grants permissions the editor does not have', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $target = userWithRoles([roleWithPermissions('Viewer', ['view_any_security_user'])]);
    $broader = roleWithPermissions('Broader', [...userManagerPermissions(), 'delete_security_user']);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['roles' => [...$target->roles->modelKeys(), $broader->id]])
        ->call('save')
        ->assertHasFormErrors(['roles']);

    expect($target->fresh()->hasRole('Broader'))->toBeFalse();
});

it('allows a role whose permissions the editor already has', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $target = userWithRoles([roleWithPermissions('Viewer', ['view_any_security_user'])]);
    $narrower = roleWithPermissions('Narrower', ['view_any_security_user', 'view_security_user']);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm(['roles' => [...$target->roles->modelKeys(), $narrower->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($target->fresh()->hasRole('Narrower'))->toBeTrue();
});

it('refuses to create a user with the admin role when the creator is not an admin', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

    Livewire::test(CreateUser::class)
        ->fillForm(newUserFormData([$admin->id], 'created-admin@example.com'))
        ->call('create')
        ->assertHasFormErrors(['roles']);

    expect(User::query()->where('email', 'created-admin@example.com')->exists())->toBeFalse();
});

it('refuses to create a user with a role that exceeds the creator permissions', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $broader = roleWithPermissions('Broader', [...userManagerPermissions(), 'delete_security_user']);

    Livewire::test(CreateUser::class)
        ->fillForm(newUserFormData([$broader->id], 'created-broader@example.com'))
        ->call('create')
        ->assertHasFormErrors(['roles']);

    expect(User::query()->where('email', 'created-broader@example.com')->exists())->toBeFalse();
});

it('lets an admin create a user with the admin role', function () {
    $user = FilamentHelper::actingAs(userManagerPermissions());
    $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
    $user->assignRole($admin);

    Livewire::test(CreateUser::class)
        ->fillForm(newUserFormData([$admin->id], 'created-by-admin@example.com'))
        ->call('create')
        ->assertHasNoFormErrors();

    expect(User::query()->where('email', 'created-by-admin@example.com')->first()?->hasRole('Admin'))->toBeTrue();
});

it('refuses a user from editing someone with permissions they do not have', function () {
    $user = FilamentHelper::actingAs(userManagerPermissions());

    $broader = userWithRoles([roleWithPermissions('Broader', [...userManagerPermissions(), 'delete_security_user'])]);
    $equal = userWithRoles([roleWithPermissions('Viewer', ['view_any_security_user'])]);

    expect($user->can('update', $broader))->toBeFalse()
        ->and($user->can('update', $equal))->toBeTrue();
});

it('refuses an invitation from a user who is not an admin when new users get the admin role', function () {
    FilamentHelper::actingAs(userManagerPermissions());

    $settings = app(UserSettings::class);
    $settings->enable_user_invitation = true;
    $settings->default_role_id = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web'])->id;
    $settings->default_company_id = Company::query()->orderBy('id')->value('id');
    $settings->save();

    Livewire::test(ListUsers::class)
        ->callAction('inviteUser', data: ['email' => 'invited-admin@example.com'])
        ->assertNotified(__('security::filament/resources/user/pages/list-user.header-actions.invite.notification.error.title'));

    expect(Invitation::query()->where('email', 'invited-admin@example.com')->exists())->toBeFalse();
});

it('hides and refuses the invite action for a user who may only view users', function () {
    Mail::fake();

    FilamentHelper::actingAs(['view_any_security_user', 'view_security_user']);

    $settings = app(UserSettings::class);
    $settings->enable_user_invitation = true;
    $settings->default_role_id = roleWithPermissions('Invited Viewer', ['view_any_security_user'])->id;
    $settings->default_company_id = Company::query()->orderBy('id')->value('id');
    $settings->save();

    Livewire::test(ListUsers::class)
        ->assertActionHidden('inviteUser')
        ->call('mountAction', 'inviteUser')
        ->set('mountedActions.0.data.email', 'invited-by-viewer@example.com')
        ->call('callMountedAction');

    expect(Invitation::query()->where('email', 'invited-by-viewer@example.com')->exists())->toBeFalse();
});

it('locks the invitation selected by the signed link', function (): void {
    FilamentHelper::bootAdminPanel();
    $invitation = Invitation::query()->create(['email' => fake()->safeEmail()]);

    $page = Livewire::test(AcceptInvitation::class, ['invitation' => $invitation->id]);

    expect(fn () => $page->set('invitation', 0))->toThrow(CannotUpdateLockedPropertyException::class);
});

it('rejects an open form once its invitation is gone', function (): void {
    FilamentHelper::bootAdminPanel();
    $invitation = Invitation::query()->create(['email' => fake()->safeEmail()]);
    $page = Livewire::test(AcceptInvitation::class, ['invitation' => $invitation->id]);

    $invitation->delete();

    $page->call('create')->assertNotFound();
});
