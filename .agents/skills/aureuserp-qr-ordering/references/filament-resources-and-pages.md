# qr-ordering Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `OrderIntentResource`

- File: `src/Filament/Resources/OrderIntentResource.php`
- Model: `OrderIntent::class`
- Registered pages/routes:
  - `index` -> `ManageOrderIntents` at `/`
- Form/table/infolist fields discovered: `TextColumn: intent_uuid`, `TextColumn: channel.name`, `TextColumn: status`, `TextColumn: total`, `TextColumn: submitted_at`, `TextColumn: acknowledged_at`
- Actions discovered: `DeleteAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/OrderIntentResource/Pages/ManageOrderIntents.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/OrderIntentResource/Tables/OrderIntentsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QrChannelResource`

- File: `src/Filament/Resources/QrChannelResource.php`
- Model: `Channel::class`
- Registered pages/routes:
  - `index` -> `ManageQrChannels` at `/`
- Form/table/infolist fields discovered: `Select: profile_id`, `TextInput: name`, `TextInput: slug`, `Select: mode`, `Toggle: requires_table_token`, `Toggle: is_active`, `TextColumn: name`, `TextColumn: slug`, `TextColumn: profile.name`, `TextColumn: mode`, `IconColumn: requires_table_token`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/QrChannelResource/Pages/ManageQrChannels.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/QrChannelResource/Schemas/QrChannelForm.php`
  - `src/Filament/Resources/QrChannelResource/Tables/QrChannelsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

