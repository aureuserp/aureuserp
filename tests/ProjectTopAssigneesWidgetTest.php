<?php

declare(strict_types=1);

use Tests\TenancyTestCase;
use Webkul\Project\Filament\Widgets\TopAssigneesWidget;

uses(TenancyTestCase::class);

it('qualifies analytic record columns when joining users', function (): void {
    $widget = new TopAssigneesWidget;
    $widget->pageFilters = [
        'selectedAssignees' => [1],
        'startDate'         => '2026-01-01',
        'endDate'           => '2026-12-31',
    ];

    $widget->bootedInteractsWithTable();

    $query = $widget->getTable()->getQuery();
    $sql = $query?->toSql();

    expect($sql)
        ->toContain('analytic_records.user_id')
        ->toContain('analytic_records.unit_amount')
        ->toContain('analytic_records.task_id')
        ->not->toMatch('/(?<!\.)`user_id`/');
});
