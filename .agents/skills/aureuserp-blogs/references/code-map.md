# blogs code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/blogs`
- Namespace mappings: `Webkul\Blog\ => src/`, `Webkul\Blog\Database\Factories\ => database/factories/`, `Webkul\Blog\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Blog\BlogServiceProvider`
- Declared plugin dependencies: `website`
- Route files: none

## Persistence

### Tables created

- `blogs_categories`
- `blogs_post_tags`
- `blogs_posts`
- `blogs_tags`

### Existing tables altered

- `blogs_categories`
- `blogs_posts`

### Models

- `src/Models/Category.php`
- `src/Models/Post.php`
- `src/Models/Tag.php`

### Model relationship methods

- `Category::creator() -> BelongsTo`
- `Category::posts() -> HasMany`
- `Post::author() -> BelongsTo`
- `Post::category() -> BelongsTo`
- `Post::creator() -> BelongsTo`
- `Post::lastEditor() -> BelongsTo`
- `Post::tags() -> BelongsTo`
- `Tag::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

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

- `src/Http/Resources/V1/CategoryResource.php`
- `src/Http/Resources/V1/PostResource.php`
- `src/Http/Resources/V1/TagResource.php`

### Policies

- `src/Policies/CategoryPolicy.php`
- `src/Policies/PostPolicy.php`
- `src/Policies/TagPolicy.php`

## Filament surface

- `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Pages/ManageCategories.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Schemas/CategoryForm.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CategoryResource/Tables/CategoriesTable.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/TagResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Schemas/TagForm.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/TagResource/Tables/TagsTable.php`
- `src/Filament/Admin/Resources/PostResource.php`
- `src/Filament/Admin/Resources/PostResource/Pages/CreatePost.php`
- `src/Filament/Admin/Resources/PostResource/Pages/EditPost.php`
- `src/Filament/Admin/Resources/PostResource/Pages/ListPosts.php`
- `src/Filament/Admin/Resources/PostResource/Pages/ViewPost.php`
- `src/Filament/Admin/Resources/PostResource/Schemas/PostForm.php`
- `src/Filament/Admin/Resources/PostResource/Schemas/PostInfolist.php`
- `src/Filament/Admin/Resources/PostResource/Tables/PostsTable.php`
- `src/Filament/Customer/Resources/CategoryResource.php`
- `src/Filament/Customer/Resources/CategoryResource/Pages/ListCategories.php`
- `src/Filament/Customer/Resources/CategoryResource/Pages/ViewCategory.php`
- `src/Filament/Customer/Resources/PostResource.php`
- `src/Filament/Customer/Resources/PostResource/Pages/ViewPost.php`

## Cross-plugin namespaces imported

- `Field`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`
- `Website`

## Existing tests

- None found
