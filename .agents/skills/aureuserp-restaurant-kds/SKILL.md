---
name: aureuserp-restaurant-kds
description: Work on restaurant kitchen stations, exclusive product/category routing, KDS ticket projections, preparation status, timers, Expo, and kitchen printing. Use for Cloud-to-Branch Edge kitchen flow.
---
# Restaurant KDS

Read [references/routing-and-tickets.md](references/routing-and-tickets.md) before changing routing, ticket state, Expo, kitchen printing, or combo preparation behavior.

- Inspect `plugins/webkul/restaurant-kds`, restaurant POS catalog/combo contracts, and `Edge/src/kds` together.
- Keep each product/category assigned to at most one preparation station per POS profile; Expo may aggregate all stations.
- Route combo components individually using their product/category, while the sold parent remains the commercial line.
- Preserve preparation-item identity across KDS, add-ons, station printing, reprints, readiness aggregation, and sync.
- Cloud owns station/rule/printer configuration; Branch Edge executes it offline and reports its applied configuration version.
- Test product-over-category precedence, order-type rules, unassigned items, add-ons, reprints, Expo, and KDS/PRINT/BOTH modes.

## Required repository context

- Read [references/code-map.md](references/code-map.md) before changing this plugin. It inventories the current provider, dependencies, tables, models, actions/services, HTTP surface, policies, Filament classes, cross-plugin imports, and tests.
- Re-run `php .agents/skills/aureuserp-plugin-builder/scripts/refresh_plugin_maps.php` after adding/removing structural files or migrations.
- Use `rg` to inspect the listed classes; the map locates code but does not replace reading the implementation.

## Task routing

- Schema/model change: inspect every migration and model relationship listed in the code map, then search the table/model name across all plugins before editing.
- API change: inspect route, controller, request, resource, policy, and Filament form together; use `aureuserp-api-builder` for the HTTP contract.
- Filament/UI change: inspect the resource plus its Pages, Schemas, Tables, relation managers, translations, policies, and both admin/customer panel registration where present.
- Cross-plugin link: read this skill and the other plugin skill, identify which plugin owns each state change, and call its action/service instead of duplicating writes.
- Report change: name the authoritative fact table/event, business timestamp, states included/excluded, company/tenant/currency/timezone scope, joins, and anti-duplication key before writing the query.
- Verification: run the narrowest existing tests from the code map, add a focused Pest test for new behavior, run `vendor/bin/pint --dirty --format agent`, and verify affected routes/UI.

## Detailed references

- Read [references/schema-and-relations.md](references/schema-and-relations.md) for tables, migration definitions, direct table consumers, models, and relationship targets.
- Read [references/filament-resources-and-pages.md](references/filament-resources-and-pages.md) for each Resource/Page, its model, routes, fields, actions, and mutation impact.
- Read [references/official-docs.md](references/official-docs.md) before changing user workflows or upstream plugin architecture.
- Rebuild these references with `php .agents/skills/aureuserp-plugin-builder/scripts/build_plugin_details.php` after migrations, models, relationships, resources, pages, forms, tables, or actions change.
- Read [references/http-api.md](references/http-api.md) for route declarations, controller methods, authorization abilities, writable request fields, and serialized response fields.
