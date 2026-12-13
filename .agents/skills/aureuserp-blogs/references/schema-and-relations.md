# blogs schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `blogs_categories`

- Defined/altered by: `database/migrations/tenant/2025_03_06_093011_create_blogs_categories_table.php`, `database/migrations/tenant/2026_08_19_000001_make_blogs_categories_translatable.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->text('sub_title')->nullable();`
- `$table->string('slug')->unique();`
- `$table->string('image')->nullable();`
- `$table->string('meta_title')->nullable();`
- `$table->string('meta_keywords')->nullable();`
- `$table->text('meta_description')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->json('name')->change();`
- `$table->json('sub_title')->nullable()->change();`
- `$table->json('meta_title')->nullable()->change();`
- `$table->json('meta_keywords')->nullable()->change();`
- `$table->json('meta_description')->nullable()->change();`
- `$table->text('name')->change();`
- `$table->text('sub_title')->nullable()->change();`
- `$table->text('meta_title')->nullable()->change();`
- `$table->text('meta_keywords')->nullable()->change();`
- `$table->text('meta_description')->nullable()->change();`
- `$table->string('name')->change();`
- `$table->string('meta_title')->nullable()->change();`
- `$table->string('meta_keywords')->nullable()->change();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/blogs/src/BlogServiceProvider.php`
- `plugins/webkul/blogs/src/Models/Category.php`

## `blogs_post_tags`

- Defined/altered by: `database/migrations/tenant/2025_03_07_065715_create_blogs_post_tags_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('blogs_tags') ->cascadeOnDelete();`
- `$table->foreignId('post_id') ->constrained('blogs_posts') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `blogs_tags` with `->cascadeOnDelete()`
- `post_id` -> `blogs_posts` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/blogs/src/BlogServiceProvider.php`
- `plugins/webkul/blogs/src/Models/Post.php`

## `blogs_posts`

- Defined/altered by: `database/migrations/tenant/2025_03_06_094011_create_blogs_posts_table.php`, `database/migrations/tenant/2025_09_03_070414_alter_blogs_posts_table.php`, `database/migrations/tenant/2026_08_13_000002_make_blogs_posts_translatable.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('title');`
- `$table->text('sub_title')->nullable();`
- `$table->text('content');`
- `$table->string('slug')->unique();`
- `$table->string('image')->nullable();`
- `$table->string('author_name')->nullable();`
- `$table->boolean('is_published')->default(0);`
- `$table->datetime('published_at')->nullable();`
- `$table->integer('visits')->default(0);`
- `$table->text('meta_title')->nullable();`
- `$table->text('meta_keywords')->nullable();`
- `$table->text('meta_description')->nullable();`
- `$table->foreignId('category_id') ->nullable() ->constrained('blogs_categories') ->nullOnDelete();`
- `$table->foreignId('author_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('last_editor_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->unsignedBigInteger('category_id')->nullable(false)->change();`
- `$table->foreign('category_id') ->references('id') ->on('blogs_categories') ->restrictOnDelete();`
- `$table->unsignedBigInteger('category_id')->nullable()->change();`
- `$table->foreign('category_id') ->references('id') ->on('blogs_categories') ->nullOnDelete();`
- `$table->json('title')->change();`
- `$table->json('sub_title')->nullable()->change();`
- `$table->json('content')->change();`
- `$table->json('meta_title')->nullable()->change();`
- `$table->json('meta_keywords')->nullable()->change();`
- `$table->json('meta_description')->nullable()->change();`
- `$table->text('title')->change();`
- `$table->text('sub_title')->nullable()->change();`
- `$table->text('content')->change();`
- `$table->text('meta_title')->nullable()->change();`
- `$table->text('meta_keywords')->nullable()->change();`
- `$table->text('meta_description')->nullable()->change();`
- `$table->string('title')->change();`

### Foreign-key links

- `category_id` -> `blogs_categories` with `->nullOnDelete()`
- `author_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `last_editor_id` -> `users` with `->nullOnDelete()`
- `category_id` -> `blogs_categories.id` with `->restrictOnDelete()`
- `category_id` -> `blogs_categories.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/blogs/src/BlogServiceProvider.php`
- `plugins/webkul/blogs/src/Models/Post.php`

## `blogs_tags`

- Defined/altered by: `database/migrations/tenant/2025_03_07_065635_create_blogs_tags_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique();`
- `$table->string('color')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/blogs/src/BlogServiceProvider.php`
- `plugins/webkul/blogs/src/Filament/Admin/Resources/PostResource/Schemas/PostForm.php`
- `plugins/webkul/blogs/src/Models/Tag.php`

# Model map

## `Category`

- File: `src/Models/Category.php`
- Explicit table: `blogs_categories`
- Relationships:
  - `posts()` - HasMany -> Post
  - `creator()` - BelongsTo -> User

## `Post`

- File: `src/Models/Post.php`
- Explicit table: `blogs_posts`
- Relationships:
  - `tags()` - BelongsToMany -> Tag
  - `category()` - BelongsTo -> Category
  - `author()` - BelongsTo -> User
  - `creator()` - BelongsTo -> User
  - `lastEditor()` - BelongsTo -> User

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `blogs_tags`
- Relationships:
  - `creator()` - BelongsTo -> User

