<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__, 4);
$pluginsRoot = $projectRoot.DIRECTORY_SEPARATOR.'plugins'.DIRECTORY_SEPARATOR.'webkul';
$skillsRoot = $projectRoot.DIRECTORY_SEPARATOR.'.agents'.DIRECTORY_SEPARATOR.'skills';

/** @return list<string> */
function phpFiles(string $directory): array
{
    if (! is_dir($directory)) {
        return [];
    }

    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $files[] = $file->getPathname();
        }
    }

    sort($files);

    return $files;
}

/** @return list<string> */
function relativePhpClasses(string $directory, string $pluginRoot): array
{
    return array_map(
        fn (string $file): string => str_replace('\\', '/', substr($file, strlen($pluginRoot) + 1)),
        phpFiles($directory),
    );
}

/** @param list<string> $items */
function bulletList(array $items, string $empty = 'None found'): string
{
    if ($items === []) {
        return '- '.$empty;
    }

    return implode("\n", array_map(fn (string $item): string => '- `'.$item.'`', $items));
}

/** @return list<string> */
function extractDependencies(string $providerContents): array
{
    if (! preg_match('/hasDependencies\s*\(\s*\[(.*?)\]\s*\)/s', $providerContents, $matches)) {
        return [];
    }

    preg_match_all("/['\"]([^'\"]+)['\"]/", $matches[1], $dependencies);

    return array_values(array_unique($dependencies[1]));
}

/** @return array{created: list<string>, altered: list<string>} */
function extractTables(array $migrationFiles): array
{
    $created = [];
    $altered = [];

    foreach ($migrationFiles as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match_all("/Schema::create\(\s*['\"]([^'\"]+)['\"]/", $contents, $createMatches);
        preg_match_all("/Schema::table\(\s*['\"]([^'\"]+)['\"]/", $contents, $alterMatches);
        $created = [...$created, ...$createMatches[1]];
        $altered = [...$altered, ...$alterMatches[1]];
    }

    $created = array_values(array_unique($created));
    $altered = array_values(array_unique($altered));
    sort($created);
    sort($altered);

    return compact('created', 'altered');
}

/** @return list<string> */
function extractExternalNamespaces(array $sourceFiles, string $ownNamespace): array
{
    $namespaces = [];

    foreach ($sourceFiles as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match_all('/^use Webkul\\\\([^\\\\;]+)\\\\/m', $contents, $matches);

        foreach ($matches[1] as $namespace) {
            if ($namespace !== $ownNamespace) {
                $namespaces[] = $namespace;
            }
        }
    }

    $namespaces = array_values(array_unique($namespaces));
    sort($namespaces);

    return $namespaces;
}

/** @return list<string> */
function extractModelRelationships(array $modelFiles, string $pluginRoot): array
{
    $relationships = [];
    $relationTypes = 'BelongsTo|BelongsToMany|HasMany|HasManyThrough|HasOne|HasOneThrough|MorphMany|MorphOne|MorphTo|MorphToMany|MorphedByMany';

    foreach ($modelFiles as $file) {
        $contents = file_get_contents($file) ?: '';
        preg_match_all('/(?:public|protected)\s+function\s+(\w+)\s*\([^)]*\)\s*:\s*('.$relationTypes.')/', $contents, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $relationships[] = basename($file, '.php').'::'.$match[1].'() -> '.$match[2];
        }
    }

    sort($relationships);

    return $relationships;
}

$pluginDirectories = array_filter(glob($pluginsRoot.DIRECTORY_SEPARATOR.'*') ?: [], 'is_dir');

foreach ($pluginDirectories as $pluginRoot) {
    $pluginName = basename($pluginRoot);
    $skillRoot = $skillsRoot.DIRECTORY_SEPARATOR.'aureuserp-'.$pluginName;

    if (! is_dir($skillRoot)) {
        continue;
    }

    $composerPath = $pluginRoot.DIRECTORY_SEPARATOR.'composer.json';
    $composer = is_file($composerPath) ? json_decode(file_get_contents($composerPath) ?: '{}', true) : [];
    $providers = $composer['extra']['laravel']['providers'] ?? [];
    $autoload = $composer['autoload']['psr-4'] ?? [];
    $ownNamespace = array_key_first($autoload) ?: '';
    $ownNamespaceRoot = rtrim($ownNamespace, '\\');
    $ownNamespaceSegment = explode('\\', $ownNamespaceRoot)[1] ?? '';

    $providerFiles = glob($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'*ServiceProvider.php') ?: [];
    $providerContents = implode("\n", array_map(fn (string $file): string => file_get_contents($file) ?: '', $providerFiles));
    $dependencies = extractDependencies($providerContents);
    $sourceFiles = phpFiles($pluginRoot.DIRECTORY_SEPARATOR.'src');
    $migrationFiles = phpFiles($pluginRoot.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'migrations');
    $tables = extractTables($migrationFiles);
    $externalNamespaces = extractExternalNamespaces($sourceFiles, $ownNamespaceSegment);

    $models = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Models', $pluginRoot);
    $modelFiles = phpFiles($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Models');
    $modelRelationships = extractModelRelationships($modelFiles, $pluginRoot);
    $actions = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Actions', $pluginRoot);
    $services = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Services', $pluginRoot);
    $enums = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Enums', $pluginRoot);
    $jobs = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Jobs', $pluginRoot);
    $events = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Events', $pluginRoot);
    $listeners = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Listeners', $pluginRoot);
    $controllers = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Controllers', $pluginRoot);
    $requests = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Requests', $pluginRoot);
    $resources = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Resources', $pluginRoot);
    $policies = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Policies', $pluginRoot);
    $filament = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Filament', $pluginRoot);
    $tests = relativePhpClasses($pluginRoot.DIRECTORY_SEPARATOR.'tests', $pluginRoot);
    $routeFiles = glob($pluginRoot.DIRECTORY_SEPARATOR.'routes'.DIRECTORY_SEPARATOR.'*.php') ?: [];
    $routes = array_map(fn (string $file): string => str_replace('\\', '/', substr($file, strlen($pluginRoot) + 1)), $routeFiles);

    $reference = "# {$pluginName} code map\n\n";
    $reference .= "> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.\n\n";
    $reference .= "## Package wiring\n\n";
    $reference .= '- Root: `plugins/webkul/'.$pluginName."`\n";
    $reference .= '- Namespace mappings: '.($autoload === [] ? 'none' : '`'.implode('`, `', array_map(fn ($namespace, $path): string => $namespace.' => '.$path, array_keys($autoload), $autoload)).'`')."\n";
    $reference .= '- Laravel providers: '.($providers === [] ? 'none declared in composer' : '`'.implode('`, `', $providers).'`')."\n";
    $reference .= '- Declared plugin dependencies: '.($dependencies === [] ? 'none' : '`'.implode('`, `', $dependencies).'`')."\n";
    $reference .= '- Route files: '.($routes === [] ? 'none' : '`'.implode('`, `', $routes).'`')."\n\n";
    $reference .= "## Persistence\n\n### Tables created\n\n".bulletList($tables['created'])."\n\n### Existing tables altered\n\n".bulletList($tables['altered'])."\n\n### Models\n\n".bulletList($models)."\n\n### Model relationship methods\n\n".bulletList($modelRelationships)."\n\n";
    $reference .= "## Application entry points\n\n### Actions\n\n".bulletList($actions)."\n\n### Services\n\n".bulletList($services)."\n\n### Enums\n\n".bulletList($enums)."\n\n### Jobs\n\n".bulletList($jobs)."\n\n### Events and listeners\n\n".bulletList([...$events, ...$listeners])."\n\n### Controllers\n\n".bulletList($controllers)."\n\n### Form requests\n\n".bulletList($requests)."\n\n### API resources\n\n".bulletList($resources)."\n\n### Policies\n\n".bulletList($policies)."\n\n";
    $reference .= "## Filament surface\n\n".bulletList($filament)."\n\n";
    $reference .= "## Cross-plugin namespaces imported\n\n".bulletList($externalNamespaces)."\n\n";
    $reference .= "## Existing tests\n\n".bulletList($tests)."\n";

    $referencesDirectory = $skillRoot.DIRECTORY_SEPARATOR.'references';
    if (! is_dir($referencesDirectory)) {
        mkdir($referencesDirectory, 0777, true);
    }
    file_put_contents($referencesDirectory.DIRECTORY_SEPARATOR.'code-map.md', $reference);

    $skillPath = $skillRoot.DIRECTORY_SEPARATOR.'SKILL.md';
    $skill = file_get_contents($skillPath) ?: '';
    if (! str_contains($skill, 'references/code-map.md')) {
        $context = "\n## Required repository context\n\n- Read [references/code-map.md](references/code-map.md) before changing this plugin. It inventories the current provider, dependencies, tables, models, actions/services, HTTP surface, policies, Filament classes, cross-plugin imports, and tests.\n- Re-run `php .agents/skills/aureuserp-plugin-builder/scripts/refresh_plugin_maps.php` after adding/removing structural files or migrations.\n- Use `rg` to inspect the listed classes; the map locates code but does not replace reading the implementation.\n";
        $skill .= $context;
    }

    if (! str_contains($skill, '## Task routing')) {
        $skill .= "\n## Task routing\n\n";
        $skill .= "- Schema/model change: inspect every migration and model relationship listed in the code map, then search the table/model name across all plugins before editing.\n";
        $skill .= "- API change: inspect route, controller, request, resource, policy, and Filament form together; use `aureuserp-api-builder` for the HTTP contract.\n";
        $skill .= "- Filament/UI change: inspect the resource plus its Pages, Schemas, Tables, relation managers, translations, policies, and both admin/customer panel registration where present.\n";
        $skill .= "- Cross-plugin link: read this skill and the other plugin skill, identify which plugin owns each state change, and call its action/service instead of duplicating writes.\n";
        $skill .= "- Report change: name the authoritative fact table/event, business timestamp, states included/excluded, company/tenant/currency/timezone scope, joins, and anti-duplication key before writing the query.\n";
        $skill .= "- Verification: run the narrowest existing tests from the code map, add a focused Pest test for new behavior, run `vendor/bin/pint --dirty --format agent`, and verify affected routes/UI.\n";
    }

    file_put_contents($skillPath, $skill);
}

echo 'Refreshed '.count($pluginDirectories)." plugin code maps.\n";
