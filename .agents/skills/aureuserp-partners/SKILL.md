---
name: aureuserp-partners
description: "Work on AureusERP canonical partner data and APIs: people, companies, addresses, banks, bank accounts, industries, tags, and titles. Use when shared customer/vendor/contact identity changes."
---
# Partners

- Treat `plugins/webkul/partners` as the canonical partner layer used by contacts, sales, purchases, accounts, employees, and website customers.
- Preserve person/company hierarchy, address purpose, bank-account ownership, company scope, soft deletes, and duplicate identity rules.
- Use relationships and API resources rather than copying partner fields into consuming modules unless a historical snapshot is required.
- Review downstream customer/vendor extensions before schema or API changes.
- Test API authorization, partial updates, soft-delete lifecycle, and at least one consuming module.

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
