# blogs HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

- No plugin route files found. UI may be registered entirely through Filament.

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/CategoryResource.php`: `id`, `name`, `sub_title`, `slug`, `image`, `image_url`, `meta_title`, `meta_keywords`, `meta_description`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`, `posts`
- `src/Http/Resources/V1/PostResource.php`: `id`, `title`, `sub_title`, `content`, `slug`, `image`, `image_url`, `author_name`, `is_published`, `published_at`, `visits`, `meta_title`, `meta_keywords`, `meta_description`, `reading_time`, `category_id`, `author_id`, `creator_id`, `last_editor_id`, `created_at`, `updated_at`, `deleted_at`, `category`, `author`, `creator`, `lastEditor`, `tags`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `sort`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`
