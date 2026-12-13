<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__, 4);
$pluginsRoot = $projectRoot.'/plugins/webkul';
$skillsRoot = $projectRoot.'/.agents/skills';

/** @return list<string> */
function detailPhpFiles(string $directory): array
{
    if (! is_dir($directory)) {
        return [];
    }

    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $files[] = str_replace('\\', '/', $file->getPathname());
        }
    }
    sort($files);

    return $files;
}

function detailRelative(string $path, string $root): string
{
    return ltrim(str_replace('\\', '/', substr($path, strlen(str_replace('\\', '/', $root)))), '/');
}

/** @return array<string, list<array{definition: string, file: string}>> */
function migrationDefinitions(string $pluginRoot): array
{
    $definitions = [];
    foreach (detailPhpFiles($pluginRoot.'/database/migrations') as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match_all('/Schema::(create|table)\(\s*[\'\"]([^\'\"]+)[\'\"]\s*,\s*function\s*\([^)]*\)\s*(?::\s*[A-Za-z_\\\\]+\s*)?(?:use\s*\([^)]*\)\s*)?\{/m', $contents, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        foreach ($matches as $match) {
            $table = $match[2][0];
            $openingBrace = strpos($contents, '{', $match[0][1]);
            if ($openingBrace === false) {
                continue;
            }
            $depth = 1;
            $position = $openingBrace + 1;
            $length = strlen($contents);
            while ($position < $length && $depth > 0) {
                if ($contents[$position] === '{') {
                    $depth++;
                } elseif ($contents[$position] === '}') {
                    $depth--;
                }
                $position++;
            }
            $block = substr($contents, $openingBrace + 1, max(0, $position - $openingBrace - 2));
            preg_match_all('/\$table->(.*?);/s', $block, $statements);
            foreach ($statements[1] as $statement) {
                $statement = trim(preg_replace('/\s+/', ' ', $statement) ?: '');
                if ($statement === '' || str_starts_with($statement, 'drop')) {
                    continue;
                }
                $definitions[$table][] = [
                    'definition' => '$table->'.$statement.';',
                    'file' => detailRelative($file, $pluginRoot),
                ];
            }
        }
    }

    ksort($definitions);

    return $definitions;
}

/** @param list<array{definition: string, file: string}> $statements
 *  @return list<string>
 */
function foreignKeySummaries(array $statements): array
{
    $foreignKeys = [];
    foreach ($statements as $statement) {
        $definition = $statement['definition'];
        if (preg_match('/foreignId\([\'\"]([^\'\"]+)[\'\"]\).*?constrained\((?:[\'\"]([^\'\"]+)[\'\"])?\)(.*);/', $definition, $match)) {
            $column = $match[1];
            $target = $match[2] ?: preg_replace('/_id$/', '', $column).' (Laravel convention; confirm target table)';
            $behavior = trim($match[3]);
            $foreignKeys[] = '`'.$column.'` -> `'.$target.'`'.($behavior !== '' ? ' with `'.$behavior.'`' : '');
            continue;
        }
        if (preg_match('/foreign\([\'\"]([^\'\"]+)[\'\"]\).*?references\([\'\"]([^\'\"]+)[\'\"]\).*?on\([\'\"]([^\'\"]+)[\'\"]\)(.*);/', $definition, $match)) {
            $foreignKeys[] = '`'.$match[1].'` -> `'.$match[3].'.'.$match[2].'`'.(trim($match[4]) !== '' ? ' with `'.trim($match[4]).'`' : '');
        }
    }

    return array_values(array_unique($foreignKeys));
}

/** @return list<array{name: string, type: string, target: string|null, foreign_key: string|null}> */
function modelRelationships(string $contents): array
{
    $types = 'BelongsTo|BelongsToMany|HasMany|HasManyThrough|HasOne|HasOneThrough|MorphMany|MorphOne|MorphTo|MorphToMany|MorphedByMany';
    preg_match_all('/(?:public|protected)\s+function\s+(\w+)\s*\([^)]*\)\s*:\s*('.$types.')\s*\{(.*?)\n\s*\}/s', $contents, $matches, PREG_SET_ORDER);
    $relations = [];
    foreach ($matches as $match) {
        preg_match('/\$(?:this|query)->(?:belongsTo|belongsToMany|hasMany|hasOne|morphMany|morphOne|morphToMany|morphedByMany)\(\s*([^,\)]+)/', $match[3], $target);
        preg_match('/(?:belongsTo|hasMany|hasOne)\([^,]+,\s*[\'\"]([^\'\"]+)[\'\"]/', $match[3], $foreignKey);
        $relations[] = [
            'name' => $match[1],
            'type' => $match[2],
            'target' => isset($target[1]) ? trim(str_replace('::class', '', $target[1])) : null,
            'foreign_key' => $foreignKey[1] ?? null,
        ];
    }

    return $relations;
}

/** @return list<string> */
function extractComponentFields(string $contents): array
{
    preg_match_all('/\b(TextInput|Textarea|Select|Toggle|Checkbox|Radio|DatePicker|DateTimePicker|TimePicker|ColorPicker|RichEditor|FileUpload|KeyValue|TagsInput|Repeater|Builder|Hidden|TextColumn|IconColumn|ImageColumn|ColorColumn|SelectColumn|ToggleColumn|TextEntry|IconEntry|ImageEntry)\s*::make\(\s*[\'\"]([^\'\"]+)[\'\"]/', $contents, $matches, PREG_SET_ORDER);
    $fields = array_map(fn (array $match): string => $match[1].': '.$match[2], $matches);

    return array_values(array_unique($fields));
}

/** @return list<string> */
function extractActions(string $contents): array
{
    preg_match_all('/\b(Action|[A-Z][A-Za-z]+Action)::make\(\s*(?:[\'\"]([^\'\"]+)[\'\"])?/', $contents, $matches, PREG_SET_ORDER);
    $actions = [];
    foreach ($matches as $match) {
        $actions[] = $match[1].(isset($match[2]) && $match[2] !== '' ? ': '.$match[2] : '');
    }

    return array_values(array_unique($actions));
}

function pageEffect(string $parent): string
{
    return match (true) {
        str_contains($parent, 'CreateRecord') => 'Creates a new model record through the resource form.',
        str_contains($parent, 'EditRecord') => 'Updates an existing model record and may expose delete/restore actions.',
        str_contains($parent, 'ViewRecord') => 'Displays a read-only record/infolist and record actions.',
        str_contains($parent, 'ListRecords') => 'Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.',
        str_contains($parent, 'ManageRelatedRecords') => 'Manages records through a parent relation and therefore affects both sides of that relation.',
        str_contains($parent, 'ManageRecords') => 'Hosts a combined record table; mutations exist only when its header/table actions register them.',
        str_contains($parent, 'SettingsPage') => 'Persists application/plugin settings rather than a normal Eloquent resource.',
        str_contains($parent, 'Dashboard') => 'Aggregates operational data into widgets; it should not become a second source of truth.',
        str_contains($parent, 'Page') => 'Custom workflow page; inspect its actions and service calls before changing behavior.',
        default => 'Inspect the parent class and actions to determine mutation and navigation effects.',
    };
}

function actionEffect(string $action): string
{
    return match (true) {
        str_starts_with($action, 'CreateAction') => 'creates a model record through the resource form',
        str_starts_with($action, 'EditAction') => 'updates the selected model record',
        str_starts_with($action, 'DeleteAction') => 'soft/permanently deletes according to the model and action configuration',
        str_starts_with($action, 'ForceDeleteAction') => 'permanently deletes a soft-deleted record',
        str_starts_with($action, 'RestoreAction') => 'restores a soft-deleted record',
        str_starts_with($action, 'ViewAction') => 'opens a read-only record view',
        str_starts_with($action, 'ReplicateAction') => 'duplicates a record and may duplicate configured relations',
        str_starts_with($action, 'Action:') => 'runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects',
        default => 'inspect the configured callback and target records before changing it',
    };
}

/** @return array{developer: list<string>, user: list<string>, note: string, baseline: list<string>} */
function officialDocs(string $plugin): array
{
    $developerBase = 'https://github.com/aureuserp/dev-docs/blob/master/';
    $userBase = 'https://github.com/aureuserp/user-guide/tree/main/';
    $developer = [$developerBase.'src/master/plugins'];
    $user = [];
    $note = 'Use official documentation for upstream intent and the checked-out code for installed-version behavior.';
    $baseline = [];

    $groups = [
        'finance' => ['accounting', 'accounts', 'invoices', 'payments'],
        'inventory' => ['inventories', 'barcode'],
        'products' => ['products'],
        'sales' => ['sales', 'purchases'],
        'partners' => ['partners', 'contacts'],
        'hr-employees' => ['employees'],
        'hr-recruitment' => ['recruitments'],
        'hr-time-off' => ['time-off'],
        'projects' => ['projects'],
        'timesheets' => ['timesheets'],
        'maintenance' => ['maintenance'],
        'manufacturing' => ['manufacturing'],
        'pos' => ['restaurant-pos', 'restaurant-kds', 'restaurant-tables', 'restaurant-reports', 'qr-ordering', 'delivery', 'shifts'],
        'general' => ['security', 'support', 'plugin-manager', 'fields', 'table-views'],
        'website' => ['website', 'blogs'],
        'platform' => ['analytics', 'chatter', 'full-calendar'],
    ];

    foreach ($groups as $group => $plugins) {
        if (! in_array($plugin, $plugins, true)) {
            continue;
        }
        switch ($group) {
            case 'finance':
                $developer[] = $developerBase.'src/master/api-reference/endpoints/accounts';
                $user[] = $userBase.'src/master/finance';
                $baseline = [
                    'Accounting UI is journal-centered: sales, purchase, bank, cash, and miscellaneous journals expose different operational queues.',
                    'Draft documents awaiting validation, posted unpaid/partial documents, due/late amounts, and reconciled payments are different facts and must not be collapsed into one status.',
                    'Financial dashboards and reports derive balances from posted journal entries/move lines and reconciliation, not document totals alone.',
                ];
                break;
            case 'inventory':
                $developer[] = $developerBase.'src/master/api-reference/endpoints/inventory';
                $user[] = $userBase.'src/master/supply-chain/inventories';
                $baseline = [
                    'Inventory work is organized by operation types: receipts, delivery orders, internal transfers, dropships, quantities, and scraps.',
                    'Ready, waiting, late, backorder, and open-operation counts are distinct operational states shown by warehouse and scheduled date.',
                    'Locations, routes/rules, lots/serials, packages, putaway, and multi-step flows are feature-dependent and must remain internally consistent.',
                ];
                break;
            case 'products':
                $developer[] = $developerBase.'src/master/api-reference/endpoints/products';
                $user[] = $userBase.'src/master/sales/sales/products-prices';
                $user[] = $userBase.'src/master/sales/sales/configuration';
                $baseline = [
                    'Products are shared master data; sell/purchase/inventory/POS behavior is configured around the same product and variant records.',
                    'Price lists, variants, attributes, packaging, UOM, taxes, and categories affect downstream quotation, stock, purchase, and POS behavior.',
                ];
                break;
            case 'sales':
                $developer[] = $developerBase.'src/master/api-reference/endpoints/sales';
                $user[] = $userBase.'src/master/sales/sales';
                $user[] = $userBase.'src/master/supply-chain';
                $baseline = [
                    'Sales follows quotation to confirmed order, delivery, invoicing, payment, and optional upsell paths; purchases follows requisition/RFQ to order, receipt, and vendor bill.',
                    'Ordered, delivered/received, and invoiced quantities are independent progress measures and support partial workflows.',
                ];
                break;
            case 'partners':
                $developer[] = $developerBase.'src/master/api-reference/endpoints/partners';
                $user[] = $userBase.'src/master/getting-started/contacts';
                $baseline = [
                    'A partner can represent a person or company and is reused as customer, vendor, contact, address, and financial counterparty.',
                    'Contact/address/bank/tag changes therefore affect every module referencing the canonical partner rather than a local copy.',
                ];
                break;
            case 'hr-employees':
                $user[] = $userBase.'src/master/human-resources/employees';
                $baseline = ['Employee setup includes departments, job positions, employment types, work locations, skills/resume, calendars, and departure lifecycle.'];
                break;
            case 'hr-recruitment':
                $user[] = $userBase.'src/master/human-resources/recruitment';
                $baseline = ['Recruitment tracks candidates/applicants through job-specific stages, interviewers, source/medium, refusal/reopen, and eventual employee creation.'];
                break;
            case 'hr-time-off':
                $user[] = $userBase.'src/master/human-resources/time-off';
                $baseline = ['Time off separates requests, allocations, accrual plans, balances, approvals, mandatory days, holidays, and employee calendar impact.'];
                break;
            case 'projects':
                $user[] = $userBase.'src/master/services/project';
                $baseline = ['Projects contain staged tasks, milestones, assignees, subtasks, deadlines, dashboards, and optional timesheet/analytic effects.'];
                break;
            case 'timesheets':
                $user[] = $userBase.'src/master/services/timesheets';
                $baseline = ['Timesheets are employee time facts linked to project/task and used by utilization, analytic, and billing flows.'];
                break;
            case 'maintenance':
                $user[] = $userBase.'src/master/supply-chain/maintenance';
                $baseline = ['Maintenance separates equipment, teams, stages, corrective requests, preventive schedules, and calendar planning.'];
                break;
            case 'manufacturing':
                $user[] = $userBase.'src/master/supply-chain/manufacturing';
                $baseline = ['Manufacturing connects BOMs, manufacturing/work orders, work centers, component consumption, finished/byproduct stock moves, productivity, and unbuild reversal.'];
                break;
            case 'pos':
                $user[] = $userBase.'src/master/sales/point-of-sale';
                $note = 'The official POS guide is the upstream baseline. Restaurant KDS, QR ordering, delivery projections, shifts, and Branch Edge are local extensions; their current code and local workflow references are authoritative.';
                $baseline = [
                    'Official POS separates manager administration from the cashier terminal while both consume the same configured data.',
                    'Admin operations include registers, orders, sessions, payments, preparation printers, customers, products, reporting, floors, taxes, categories/attributes, and settings.',
                    'Restaurant terminals start from floors/tables and add guests, transfer/merge, split/early receipt, eat-in/take-out, active-order, refund, invoice, and reprint workflows.',
                    'Sessions, orders, receipts, and tracking references are separate identifiers; local Edge additions must preserve stable Cloud identities during replay.',
                ];
                break;
            case 'general':
                $developer[] = $developerBase.'src/master/architecture/plugins.md';
                $user[] = $userBase.'src/master/general-settings';
                $baseline = ['General settings cover companies, currencies, users, roles, teams, portal access, two-factor authentication, branding, custom fields, sequences, and plugin lifecycle.'];
                break;
            case 'website':
                $user[] = $userBase.'src/master';
                $baseline = ['Public/customer content must remain separated from administrator editing, publication state, authentication, branding, and tenant-domain routing.'];
                break;
            case 'platform':
                $developer[] = $developerBase.'src/master/advanced';
                $baseline = ['Shared platform plugins provide reusable behavior to domain modules and should not become owners of domain-specific state.'];
                break;
        }
    }

    return compact('developer', 'user', 'note', 'baseline');
}

$pluginDirectories = array_filter(glob($pluginsRoot.'/*') ?: [], 'is_dir');
$allProjectFiles = detailPhpFiles($projectRoot.'/app');
foreach ($pluginDirectories as $directory) {
    $allProjectFiles = [...$allProjectFiles, ...detailPhpFiles($directory.'/src')];
}
$allProjectContents = [];
foreach (array_values(array_unique($allProjectFiles)) as $file) {
    $allProjectContents[$file] = file_get_contents($file) ?: '';
}

foreach ($pluginDirectories as $pluginRoot) {
    $plugin = basename($pluginRoot);
    $skillRoot = $skillsRoot.'/aureuserp-'.$plugin;
    if (! is_dir($skillRoot)) {
        continue;
    }
    $references = $skillRoot.'/references';
    if (! is_dir($references)) {
        mkdir($references, 0777, true);
    }

    $definitions = migrationDefinitions($pluginRoot);
    $schema = "# {$plugin} schema and relationships\n\n";
    $schema .= "> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.\n\n";
    foreach ($definitions as $table => $statements) {
        $schema .= "## `{$table}`\n\n";
        $files = array_values(array_unique(array_column($statements, 'file')));
        $schema .= '- Defined/altered by: `'.implode('`, `', $files)."`\n\n";
        $schema .= "### Column, key, and index definitions\n\n";
        foreach ($statements as $statement) {
            $schema .= '- `'.$statement['definition'].'`' . "\n";
        }
        $foreignKeys = foreignKeySummaries($statements);
        $schema .= "\n### Foreign-key links\n\n";
        if ($foreignKeys === []) {
            $schema .= "- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.\n";
        } else {
            foreach ($foreignKeys as $foreignKey) {
                $schema .= '- '.$foreignKey."\n";
            }
        }
        $schema .= "\n### Code touching this table directly\n\n";
        $touching = [];
        foreach ($allProjectContents as $file => $contents) {
            if (str_contains($contents, $table)) {
                $touching[] = detailRelative($file, $projectRoot);
            }
        }
        $touching = array_values(array_unique($touching));
        sort($touching);
        foreach (array_slice($touching, 0, 40) as $file) {
            $schema .= '- `'.$file."`\n";
        }
        if (count($touching) > 40) {
            $schema .= '- … '.(count($touching) - 40)." additional files; search the table name before editing.\n";
        }
        $schema .= "\n";
    }

    $modelFiles = detailPhpFiles($pluginRoot.'/src/Models');
    $schema .= "# Model map\n\n";
    foreach ($modelFiles as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match('/class\s+(\w+)/', $contents, $class);
        preg_match('/protected\s+\$table\s*=\s*[\'\"]([^\'\"]+)/', $contents, $table);
        preg_match('/use\s+([^;]+);\s*\n\s*\{/s', $contents, $traits);
        $className = $class[1] ?? basename($file, '.php');
        $schema .= "## `{$className}`\n\n";
        $schema .= '- File: `'.detailRelative($file, $pluginRoot)."`\n";
        $schema .= '- Explicit table: '.(isset($table[1]) ? '`'.$table[1].'`' : 'Eloquent convention / inherited')."\n";
        $relations = modelRelationships($contents);
        if ($relations === []) {
            $schema .= "- Relationships: none declared in this class.\n\n";
        } else {
            $schema .= "- Relationships:\n";
            foreach ($relations as $relation) {
                $details = $relation['type'];
                if ($relation['target']) {
                    $details .= ' -> '.$relation['target'];
                }
                if ($relation['foreign_key']) {
                    $details .= ' via `'.$relation['foreign_key'].'`';
                }
                $schema .= '  - `'.$relation['name'].'()` - '.$details."\n";
            }
            $schema .= "\n";
        }
    }
    file_put_contents($references.'/schema-and-relations.md', $schema);

    $ui = "# {$plugin} Filament resources and pages\n\n";
    $ui .= "> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.\n\n";
    $filamentFiles = detailPhpFiles($pluginRoot.'/src/Filament');
    $resourceFiles = array_values(array_filter($filamentFiles, fn (string $file): bool => str_ends_with($file, 'Resource.php')));
    foreach ($resourceFiles as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match('/class\s+(\w+)/', $contents, $class);
        preg_match('/protected\s+static\s+\?string\s+\$model\s*=\s*([^;]+)/', $contents, $model);
        preg_match_all('/[\'\"]([a-zA-Z0-9_-]+)[\'\"]\s*=>\s*([^,]+)::route\(\s*[\'\"]([^\'\"]+)/', $contents, $pages, PREG_SET_ORDER);
        $resourceName = $class[1] ?? basename($file, '.php');
        $ui .= "## `{$resourceName}`\n\n";
        $ui .= '- File: `'.detailRelative($file, $pluginRoot)."`\n";
        $ui .= '- Model: '.(isset($model[1]) ? '`'.trim($model[1]).'`' : 'inherited/dynamic')."\n";
        if ($pages !== []) {
            $ui .= "- Registered pages/routes:\n";
            foreach ($pages as $page) {
                $ui .= '  - `'.$page[1].'` -> `'.trim($page[2]).'` at `'.$page[3]."`\n";
            }
        }
        $resourceDirectory = dirname($file).'/'.$resourceName;
        $supportingFiles = array_values(array_filter($filamentFiles, fn (string $candidate): bool => str_starts_with($candidate, $resourceDirectory.'/')));
        $fields = extractComponentFields($contents);
        $actions = extractActions($contents);
        foreach ($supportingFiles as $supportingFile) {
            $supportingContents = file_get_contents($supportingFile) ?: '';
            $fields = [...$fields, ...extractComponentFields($supportingContents)];
            $actions = [...$actions, ...extractActions($supportingContents)];
        }
        $fields = array_values(array_unique($fields));
        $actions = array_values(array_unique($actions));
        $ui .= '- Form/table/infolist fields discovered: '.($fields === [] ? 'none in local class (possibly inherited)' : '`'.implode('`, `', $fields).'`')."\n";
        $ui .= '- Actions discovered: '.($actions === [] ? 'none in local class (possibly inherited)' : '`'.implode('`, `', $actions).'`')."\n";
        if ($actions !== []) {
            $ui .= "- Action effects:\n";
            foreach ($actions as $action) {
                $ui .= '  - `'.$action.'` - '.actionEffect($action).".\n";
            }
        }
        if ($supportingFiles !== []) {
            $ui .= "- Supporting classes:\n";
            foreach ($supportingFiles as $supportingFile) {
                $supportingContents = file_get_contents($supportingFile) ?: '';
                preg_match('/class\s+\w+\s+extends\s+([^\s{]+)/', $supportingContents, $parent);
                $ui .= '  - `'.detailRelative($supportingFile, $pluginRoot).'`';
                if (isset($parent[1])) {
                    $ui .= ' - '.pageEffect($parent[1]);
                }
                $ui .= "\n";
            }
        }
        $ui .= "\n### Impact checklist\n\n";
        $ui .= "- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.\n";
        $ui .= "- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.\n";
        $ui .= "- Verify policy and Shield permission for navigation visibility and every mutation.\n\n";
    }

    $customPages = array_values(array_filter($filamentFiles, fn (string $file): bool => str_contains($file, '/Pages/') && ! str_contains($file, 'Resource/')));
    if ($customPages !== []) {
        $ui .= "# Standalone/custom pages\n\n";
        foreach ($customPages as $pageFile) {
            $contents = file_get_contents($pageFile) ?: '';
            preg_match('/class\s+(\w+)\s+extends\s+([^\s{]+)/', $contents, $class);
            $actions = extractActions($contents);
            $ui .= '- `'.detailRelative($pageFile, $pluginRoot).'` - '.pageEffect($class[2] ?? 'Page');
            if ($actions !== []) {
                $ui .= ' Actions: `'.implode('`, `', $actions).'`.';
            }
            $ui .= "\n";
        }
    }
    file_put_contents($references.'/filament-resources-and-pages.md', $ui);

    $http = "# {$plugin} HTTP API and web routes\n\n";
    $http .= "> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.\n\n";
    $routeFiles = detailPhpFiles($pluginRoot.'/routes');
    $http .= "## Routes\n\n";
    if ($routeFiles === []) {
        $http .= "- No plugin route files found. UI may be registered entirely through Filament.\n\n";
    } else {
        foreach ($routeFiles as $routeFile) {
            $contents = file_get_contents($routeFile) ?: '';
            $http .= '### `'.detailRelative($routeFile, $pluginRoot)."`\n\n";
            preg_match_all('/Route::.*?;/s', $contents, $routeStatements);
            if ($routeStatements[0] === []) {
                $http .= "- No direct `Route::...;` statement detected; inspect nested groups/macros in the file.\n";
            } else {
                foreach ($routeStatements[0] as $statement) {
                    $statement = trim(preg_replace('/\s+/', ' ', $statement) ?: '');
                    $http .= '- `'.str_replace('`', '\\`', $statement)."`\n";
                }
            }
            $http .= "\n";
        }
    }

    $controllerFiles = detailPhpFiles($pluginRoot.'/src/Http/Controllers');
    $http .= "## Controllers and endpoint effects\n\n";
    if ($controllerFiles === []) {
        $http .= "- No plugin HTTP controllers found.\n\n";
    } else {
        foreach ($controllerFiles as $controllerFile) {
            $contents = file_get_contents($controllerFile) ?: '';
            preg_match('/class\s+(\w+)/', $contents, $controllerClass);
            $http .= '### `'.($controllerClass[1] ?? basename($controllerFile, '.php'))."`\n\n";
            $http .= '- File: `'.detailRelative($controllerFile, $pluginRoot)."`\n";
            preg_match_all('/public\s+function\s+(\w+)\s*\((.*?)\)\s*(?::\s*([^\s{]+))?\s*\{/s', $contents, $methods, PREG_SET_ORDER);
            if ($methods === []) {
                $http .= "- Public endpoint methods: none detected.\n\n";
                continue;
            }
            $http .= "- Public methods:\n";
            foreach ($methods as $method) {
                $parameters = trim(preg_replace('/\s+/', ' ', $method[2]) ?: '');
                $http .= '  - `'.$method[1].'('.$parameters.')'.(isset($method[3]) ? ': '.$method[3] : '')."`\n";
            }
            preg_match_all('/Gate::authorize\(\s*[\'\"]([^\'\"]+)/', $contents, $abilities);
            if ($abilities[1] !== []) {
                $http .= '- Gate abilities: `'.implode('`, `', array_values(array_unique($abilities[1])))."`\n";
            }
            preg_match_all('/app\(\s*([^\)]+)::class\s*\)|([A-Z][A-Za-z0-9_]+)::query\(\)/', $contents, $effects, PREG_SET_ORDER);
            $effectTargets = [];
            foreach ($effects as $effect) {
                $effectTargets[] = trim($effect[1] ?: $effect[2]);
            }
            if ($effectTargets !== []) {
                $http .= '- Action/model targets detected: `'.implode('`, `', array_values(array_unique($effectTargets)))."`\n";
            }
            $http .= "\n";
        }
    }

    $requestFiles = detailPhpFiles($pluginRoot.'/src/Http/Requests');
    $http .= "## Form Request writable fields\n\n";
    if ($requestFiles === []) {
        $http .= "- No plugin Form Request classes found.\n\n";
    } else {
        foreach ($requestFiles as $requestFile) {
            $contents = file_get_contents($requestFile) ?: '';
            preg_match_all('/[\'\"]([^\'\"]+)[\'\"]\s*=>\s*\[/', $contents, $fields);
            $http .= '- `'.detailRelative($requestFile, $pluginRoot).'`: '.($fields[1] === [] ? 'rules are inherited/dynamic; inspect the class' : '`'.implode('`, `', array_values(array_unique($fields[1]))).'`')."\n";
        }
        $http .= "\n";
    }

    $resourceFiles = detailPhpFiles($pluginRoot.'/src/Http/Resources');
    $http .= "## JSON Resource fields\n\n";
    if ($resourceFiles === []) {
        $http .= "- No plugin JsonResource classes found.\n";
    } else {
        foreach ($resourceFiles as $resourceFile) {
            $contents = file_get_contents($resourceFile) ?: '';
            preg_match_all('/[\'\"]([^\'\"]+)[\'\"]\s*=>/', $contents, $fields);
            $http .= '- `'.detailRelative($resourceFile, $pluginRoot).'`: '.($fields[1] === [] ? 'serialization is inherited/dynamic' : '`'.implode('`, `', array_values(array_unique($fields[1]))).'`')."\n";
        }
    }
    file_put_contents($references.'/http-api.md', $http);

    $docs = officialDocs($plugin);
    $official = "# Official documentation for {$plugin}\n\n";
    $official .= $docs['note']."\n\n## Developer documentation\n\n";
    foreach ($docs['developer'] as $url) {
        $official .= '- '.$url."\n";
    }
    $official .= "\n## User guide\n\n";
    if ($docs['user'] === []) {
        $official .= "- No direct user-guide section was identified. Use the nearest consuming module's guide and current code.\n";
    } else {
        foreach ($docs['user'] as $url) {
            $official .= '- '.$url."\n";
        }
    }
    $official .= "\n## Functional baseline extracted from the official guide\n\n";
    if ($docs['baseline'] === []) {
        $official .= "- No direct workflow baseline was available for this shared/technical plugin; rely on the developer docs and its consuming modules.\n";
    } else {
        foreach ($docs['baseline'] as $baseline) {
            $official .= '- '.$baseline."\n";
        }
    }
    $official .= "\n## How to use these sources\n\n";
    $official .= "- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.\n";
    $official .= "- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.\n";
    $official .= "- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.\n";
    file_put_contents($references.'/official-docs.md', $official);

    $skillPath = $skillRoot.'/SKILL.md';
    $skill = file_get_contents($skillPath) ?: '';
    if (! str_contains($skill, 'schema-and-relations.md')) {
        $skill .= "\n## Detailed references\n\n";
        $skill .= "- Read [references/schema-and-relations.md](references/schema-and-relations.md) for tables, migration definitions, direct table consumers, models, and relationship targets.\n";
        $skill .= "- Read [references/filament-resources-and-pages.md](references/filament-resources-and-pages.md) for each Resource/Page, its model, routes, fields, actions, and mutation impact.\n";
        $skill .= "- Read [references/http-api.md](references/http-api.md) for route declarations, controller methods, authorization abilities, writable request fields, and serialized response fields.\n";
        $skill .= "- Read [references/official-docs.md](references/official-docs.md) before changing user workflows or upstream plugin architecture.\n";
        $skill .= "- Rebuild these references with `php .agents/skills/aureuserp-plugin-builder/scripts/build_plugin_details.php` after migrations, models, relationships, resources, pages, forms, tables, or actions change.\n";
    }
    if (! str_contains($skill, 'references/http-api.md')) {
        $skill .= "- Read [references/http-api.md](references/http-api.md) for route declarations, controller methods, authorization abilities, writable request fields, and serialized response fields.\n";
    }
    file_put_contents($skillPath, $skill);
}

echo 'Built detailed references for '.count($pluginDirectories)." plugins.\n";
