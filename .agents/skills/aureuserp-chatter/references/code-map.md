# chatter code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/chatter`
- Namespace mappings: `Webkul\Chatter\ => src/`, `Webkul\Chatter\Database\Factories\ => database/factories/`, `Webkul\Chatter\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Chatter\ChatterServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `chatter_attachments`
- `chatter_followers`
- `chatter_messages`

### Existing tables altered

- `chatter_messages`

### Models

- `src/Models/Attachment.php`
- `src/Models/Follower.php`
- `src/Models/Message.php`

### Model relationship methods

- `Attachment::creator() -> BelongsTo`
- `Follower::followable() -> MorphTo`
- `Follower::partner() -> BelongsTo`
- `Message::messageable() -> MorphTo`

## Application entry points

### Actions

- None found

### Services

- `src/Services/ChatterCleanupService.php`
- `src/Services/ChatterNotificationService.php`

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/AttachmentResource.php`
- `src/Http/Resources/V1/FollowerResource.php`
- `src/Http/Resources/V1/MessageResource.php`

### Policies

- None found

## Filament surface

- `src/Filament/Actions/ActivityTableAction.php`
- `src/Filament/Actions/ChatterAction.php`
- `src/Filament/Actions/Chatter/ActivityAction.php`
- `src/Filament/Actions/Chatter/ActivityActions/MarkAsDoneAction.php`
- `src/Filament/Actions/Chatter/FileAction.php`
- `src/Filament/Actions/Chatter/FiltersAction.php`
- `src/Filament/Actions/Chatter/FollowerAction.php`
- `src/Filament/Actions/Chatter/LogAction.php`
- `src/Filament/Actions/Chatter/MessageAction.php`
- `src/Filament/Infolists/Components/Activities/ActivitiesRepeatableEntry.php`
- `src/Filament/Infolists/Components/Activities/ContentTextEntry.php`
- `src/Filament/Infolists/Components/Activities/TitleTextEntry.php`
- `src/Filament/Infolists/Components/Messages/ContentTextEntry.php`
- `src/Filament/Infolists/Components/Messages/MessageRepeatableEntry.php`
- `src/Filament/Infolists/Components/Messages/TitleTextEntry.php`
- `src/Filament/Pages/Concerns/HasChatter.php`
- `src/Filament/Widgets/ChatterWidget.php`

## Cross-plugin namespaces imported

- `Partner`
- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
