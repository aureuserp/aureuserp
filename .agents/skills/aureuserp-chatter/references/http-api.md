# chatter HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

- No plugin route files found. UI may be registered entirely through Filament.

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/AttachmentResource.php`: `id`, `name`, `file_size`, `messageable`, `file_path`, `original_file_name`, `mime_type`, `url`, `company_id`, `creator_id`, `message_id`, `created_at`, `updated_at`, `company`, `creator`, `message`
- `src/Http/Resources/V1/FollowerResource.php`: `id`, `followable_id`, `followable_type`, `partner_id`, `followed_at`, `created_at`, `updated_at`, `partner`
- `src/Http/Resources/V1/MessageResource.php`: `id`, `type`, `name`, `subject`, `body`, `summary`, `is_internal`, `date_deadline`, `pinned_at`, `log_name`, `event`, `properties`, `messageable_type`, `messageable_id`, `company_id`, `activity_type_id`, `assigned_to`, `causer_type`, `causer_id`, `created_at`, `updated_at`, `company`, `activityType`, `assignedTo`
