# chatter schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `chatter_attachments`

- Defined/altered by: `database/migrations/tenant/2024_12_23_080148_create_chatter_attachments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('message_id')->nullable()->comment('Message');`
- `$table->string('file_size')->nullable()->comment('File Size');`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->morphs('messageable');`
- `$table->string('file_path')->nullable()->comment('File Path');`
- `$table->string('original_file_name')->nullable()->comment('Original File Name');`
- `$table->string('mime_type')->nullable()->comment('Mime Type');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('cascade');`
- `$table->foreign('message_id')->references('id')->on('chatter_messages')->onDelete('cascade');`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('cascade')`
- `message_id` -> `chatter_messages.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/chatter/src/ChatterServiceProvider.php`
- `plugins/webkul/chatter/src/Models/Attachment.php`
- `plugins/webkul/chatter/src/Services/ChatterCleanupService.php`

## `chatter_followers`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101222_create_chatter_followers_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->morphs('followable');`
- `$table->unsignedBigInteger('partner_id')->nullable();`
- `$table->timestamp('followed_at')->nullable();`
- `$table->timestamps();`
- `$table->unique(['followable_type', 'followable_id', 'partner_id'], 'chatter_followers_unique');`
- `$table->foreign('partner_id')->references('id')->on('partners_partners')->onDelete('cascade');`

### Foreign-key links

- `partner_id` -> `partners_partners.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/chatter/src/ChatterServiceProvider.php`
- `plugins/webkul/chatter/src/Models/Follower.php`
- `plugins/webkul/chatter/src/Services/ChatterCleanupService.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Pages/ListTasks.php`

## `chatter_messages`

- Defined/altered by: `database/migrations/tenant/2024_12_23_062355_create_chatter_messages_table.php`, `database/migrations/tenant/2025_03_12_072356_add_column_is_read_to_chatter_messages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->unsignedBigInteger('activity_type_id')->nullable()->comment('Activity Type');`
- `$table->unsignedBigInteger('assigned_to')->nullable()->comment('Assigned To');`
- `$table->morphs('messageable');`
- `$table->string('type')->nullable()->comment('Message Type');`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->string('subject')->nullable()->comment('Subject');`
- `$table->text('body')->nullable()->comment('Body');`
- `$table->text('summary')->nullable()->comment('Summary');`
- `$table->boolean('is_internal')->nullable()->comment('Is Internal');`
- `$table->date('date_deadline')->nullable()->comment('Date');`
- `$table->date('pinned_at')->nullable()->comment('Pinned At');`
- `$table->string('log_name')->nullable();`
- `$table->nullableMorphs('causer');`
- `$table->string('event')->nullable();`
- `$table->json('properties')->nullable();`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');`
- `$table->foreign('activity_type_id')->references('id')->on('activity_types')->onDelete('cascade');`
- `$table->foreign('assigned_to')->references('id')->on('users')->onDelete('cascade');`
- `$table->timestamps();`
- `$table->boolean('is_read')->default(0)->after('is_internal');`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('cascade')`
- `activity_type_id` -> `activity_types.id` with `->onDelete('cascade')`
- `assigned_to` -> `users.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/chatter/src/ChatterServiceProvider.php`
- `plugins/webkul/chatter/src/Models/Message.php`
- `plugins/webkul/chatter/src/Services/ChatterCleanupService.php`

# Model map

## `Attachment`

- File: `src/Models/Attachment.php`
- Explicit table: `chatter_attachments`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Follower`

- File: `src/Models/Follower.php`
- Explicit table: `chatter_followers`
- Relationships:
  - `followable()` - MorphTo
  - `partner()` - BelongsTo -> Partner via `partner_id`

## `Message`

- File: `src/Models/Message.php`
- Explicit table: `chatter_messages`
- Relationships:
  - `messageable()` - MorphTo

