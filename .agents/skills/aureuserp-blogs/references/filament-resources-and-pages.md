# blogs Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `CategoryResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ManageCategories` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: slug`, `TextInput: sub_title`, `TextColumn: name`, `TextColumn: created_at`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Pages/ManageCategories.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Schemas/CategoryForm.php`
  - `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Tables/CategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TagResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/TagResource.php`
- Model: `Tag::class`
- Registered pages/routes:
  - `index` -> `ManageTags` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextColumn: name`, `ColorColumn: color`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Schemas/TagForm.php`
  - `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Tables/TagsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PostResource`

- File: `src/Filament/Admin/Resources/PostResource.php`
- Model: `Post::class`
- Registered pages/routes:
  - `index` -> `ListPosts` at `/`
  - `create` -> `CreatePost` at `/create`
  - `view` -> `ViewPost` at `/{record}`
  - `edit` -> `EditPost` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: title`, `TextInput: slug`, `Textarea: sub_title`, `RichEditor: content`, `FileUpload: image`, `TextInput: meta_title`, `TextInput: meta_keywords`, `Textarea: meta_description`, `Select: category_id`, `Select: tags`, `TextInput: name`, `ColorPicker: color`, `TextEntry: title`, `TextEntry: content`, `ImageEntry: image`, `TextEntry: meta_title`, `TextEntry: meta_keywords`, `TextEntry: meta_description`, `TextEntry: author.name`, `TextEntry: creator.name`, `TextEntry: published_at`, `TextEntry: created_at`, `TextEntry: updated_at`, `IconEntry: is_published`, `TextEntry: category.name`, `TextEntry: tags.name`, `TextColumn: title`, `TextColumn: slug`, `TextColumn: author.name`, `TextColumn: category.name`, `TextColumn: creator.name`, `IconColumn: is_published`, `TextColumn: updated_at`, `TextColumn: created_at`
- Actions discovered: `Action: publish`, `Action: draft`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `Action: publish` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: draft` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Resources/PostResource/Pages/CreatePost.php` - Creates a new model record through the resource form.
  - `src/Filament/Admin/Resources/PostResource/Pages/EditPost.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Admin/Resources/PostResource/Pages/ListPosts.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Admin/Resources/PostResource/Pages/ViewPost.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Admin/Resources/PostResource/Schemas/PostForm.php`
  - `src/Filament/Admin/Resources/PostResource/Schemas/PostInfolist.php`
  - `src/Filament/Admin/Resources/PostResource/Tables/PostsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CategoryResource`

- File: `src/Filament/Customer/Resources/CategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ListCategories` at `/`
  - `view` -> `ViewCategory` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Customer/Resources/CategoryResource/Pages/ListCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Customer/Resources/CategoryResource/Pages/ViewCategory.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PostResource`

- File: `src/Filament/Customer/Resources/PostResource.php`
- Model: `Post::class`
- Registered pages/routes:
  - `view` -> `ViewPost` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Customer/Resources/PostResource/Pages/ViewPost.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

