# timesheets Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `TimesheetResource`

- File: `src/Filament/Resources/TimesheetResource.php`
- Model: `Timesheet::class`
- Registered pages/routes:
  - `index` -> `ManageTimesheets` at `/`
- Form/table/infolist fields discovered: `Hidden: type`, `DatePicker: date`, `Select: user_id`, `Select: project_id`, `Select: task_id`, `TextInput: name`, `TextInput: unit_amount`, `TextColumn: date`, `TextColumn: user.name`, `TextColumn: project.name`, `TextColumn: task.title`, `TextColumn: name`, `TextColumn: unit_amount`, `TextColumn: created_at`, `TextColumn: updated_at`, `DatePicker: date_from`, `DatePicker: date_until`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TimesheetResource/Pages/ManageTimesheets.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/TimesheetResource/Schemas/TimesheetForm.php`
  - `src/Filament/Resources/TimesheetResource/Tables/TimesheetsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

