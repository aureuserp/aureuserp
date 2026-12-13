# restaurant-reports code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/restaurant-reports`
- Namespace mappings: `Webkul\RestaurantReports\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: `restaurant-pos`
- Route files: `routes/api.php`

## Persistence

### Tables created

- None found

### Existing tables altered

- None found

### Models

- None found

### Model relationship methods

- None found

## Application entry points

### Actions

- None found

### Services

- `src/Services/RestaurantOperationalReport.php`

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/RestaurantReportController.php`

### Form requests

- `src/Http/Requests/ReportPeriodRequest.php`

### API resources

- None found

### Policies

- None found

## Filament surface

- `src/Filament/Pages/FoodCostWasteReport.php`
- `src/Filament/Pages/RestaurantDashboard.php`
- `src/Filament/Pages/ShiftAuditReport.php`
- `src/Filament/Widgets/DailyRevenueChartWidget.php`
- `src/Filament/Widgets/FoodCostWasteSummaryWidget.php`
- `src/Filament/Widgets/OperationalPerformanceOverviewWidget.php`
- `src/Filament/Widgets/OrderTypesChartWidget.php`
- `src/Filament/Widgets/RestaurantStatsOverviewWidget.php`
- `src/Filament/Widgets/ShiftVariancesTableWidget.php`
- `src/Filament/Widgets/TopSellingDishesWidget.php`

## Cross-plugin namespaces imported

- `Account`
- `PluginManager`
- `RestaurantPos`
- `Security`
- `Shifts`
- `Support`

## Existing tests

- None found
