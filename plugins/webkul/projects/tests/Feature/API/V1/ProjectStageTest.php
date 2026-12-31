<?php

use Webkul\Project\Models\ProjectStage;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('projects');

    SecurityHelper::disableUserEvents();
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function actingAsProjectStageApiUser(array $permissions = []): User
{
    $user = SecurityHelper::authenticateWithPermissions($permissions);

    $user->forceFill([
        'resource_permission' => PermissionType::GLOBAL,
    ])->saveQuietly();

    return $user;
}

function projectStageRoute(string $action, mixed $stage = null): string
{
    $name = "admin.api.v1.projects.project-stages.{$action}";

    return $stage ? route($name, $stage) : route($name);
}

it('requires authentication to list project stages', function (): void {
    $this->getJson(projectStageRoute('index'))
        ->assertUnauthorized();
});

it('forbids listing project stages without permission', function (): void {
    actingAsProjectStageApiUser();

    $this->getJson(projectStageRoute('index'))
        ->assertForbidden();
});

it('lists project stages for authorized users', function (): void {
    actingAsProjectStageApiUser(['view_any_project_project::stage']);

    $stages = ProjectStage::factory()->count(2)->create();

    $response = $this->getJson(projectStageRoute('index'))
        ->assertOk();

    // Verify our test stages are in the response
    $responseData = $response->json('data');
    $responseIds = collect($responseData)->pluck('id')->toArray();

    expect($responseIds)->toContain($stages[0]->id, $stages[1]->id);
});

it('creates a project stage with valid payload', function (): void {
    actingAsProjectStageApiUser(['create_project_project::stage']);

    $payload = ProjectStage::factory()->make()->toArray();

    $response = $this->postJson(projectStageRoute('store'), $payload);

    $response
        ->assertCreated()
        ->assertJsonPath('message', 'Project stage created successfully.')
        ->assertJsonPath('data.name', $payload['name']);

    $this->assertDatabaseHas('projects_project_stages', [
        'name' => $payload['name'],
    ]);
});

it('validates required fields when creating a project stage', function (): void {
    actingAsProjectStageApiUser(['create_project_project::stage']);

    $this->postJson(projectStageRoute('store'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});

it('shows a project stage for authorized users', function (): void {
    actingAsProjectStageApiUser(['view_project_project::stage']);

    $stage = ProjectStage::factory()->create();

    $this->getJson(projectStageRoute('show', $stage))
        ->assertOk()
        ->assertJsonPath('data.id', $stage->id);
});

it('returns 404 for a non-existent project stage', function (): void {
    actingAsProjectStageApiUser(['view_project_project::stage']);

    $this->getJson(projectStageRoute('show', 999999))
        ->assertNotFound();
});

it('updates a project stage for authorized users', function (): void {
    actingAsProjectStageApiUser(['update_project_project::stage']);

    $stage = ProjectStage::factory()->create();
    $updatedName = ProjectStage::factory()->make()->name;

    $this->patchJson(projectStageRoute('update', $stage), ['name' => $updatedName])
        ->assertOk()
        ->assertJsonPath('message', 'Project stage updated successfully.')
        ->assertJsonPath('data.name', $updatedName);

    $this->assertDatabaseHas('projects_project_stages', [
        'id'   => $stage->id,
        'name' => $updatedName,
    ]);
});

it('deletes a project stage for authorized users', function (): void {
    actingAsProjectStageApiUser(['delete_project_project::stage']);

    $stage = ProjectStage::factory()->create();

    $this->deleteJson(projectStageRoute('destroy', $stage))
        ->assertOk()
        ->assertJsonPath('message', 'Project stage deleted successfully.');

    $this->assertSoftDeleted('projects_project_stages', [
        'id' => $stage->id,
    ]);
});

it('restores a project stage for authorized users', function (): void {
    actingAsProjectStageApiUser(['restore_project_project::stage']);

    $stage = ProjectStage::factory()->create();
    $stage->delete();

    $this->postJson(projectStageRoute('restore', $stage->id))
        ->assertOk()
        ->assertJsonPath('message', 'Project stage restored successfully.');

    $this->assertDatabaseHas('projects_project_stages', [
        'id'         => $stage->id,
        'deleted_at' => null,
    ]);
});

it('force deletes a project stage for authorized users', function (): void {
    actingAsProjectStageApiUser(['force_delete_project_project::stage']);

    $stage = ProjectStage::factory()->create();
    $stage->delete();

    $this->deleteJson(projectStageRoute('force-destroy', $stage->id))
        ->assertOk()
        ->assertJsonPath('message', 'Project stage permanently deleted.');

    $this->assertDatabaseMissing('projects_project_stages', [
        'id' => $stage->id,
    ]);
});
