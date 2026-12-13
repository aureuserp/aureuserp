<?php

namespace Webkul\Field\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Field\Traits\HasCustomFields;

class Field extends Model implements Sortable
{
    use SoftDeletes, SortableTrait;

    /**
     * Resolved custom fields, keyed by customizable model class.
     *
     * @var array<class-string, Collection>
     */
    protected static array $customizableCache = [];

    /**
     * Table name.
     *
     * @var string
     */
    protected $table = 'custom_fields';

    /**
     * Table name.
     *
     * @var string
     */
    protected $casts = [
        'is_visible'         => 'boolean',
        'allow_export'       => 'boolean',
        'definition_version' => 'integer',
        'is_multiselect'     => 'boolean',
        'options'            => 'array',
        'form_settings'      => 'array',
        'table_settings'     => 'array',
        'infolist_settings'  => 'array',
    ];

    /**
     * Fillable.
     *
     * @var array
     */
    protected $fillable = [
        'is_visible',
        'allow_export',
        'code',
        'name',
        'type',
        'input_type',
        'is_multiselect',
        'datalist',
        'options',
        'form_settings',
        'use_in_table',
        'table_settings',
        'infolist_settings',
        'sort',
        'customizable_type',
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::saving(function (self $field): void {
            if ($field->exists && $field->isDirty(['code', 'customizable_type', 'type', 'input_type', 'is_multiselect'])) {
                throw ValidationException::withMessages(['code' => __('fields::filament/resources/field.locked')]);
            }

            $target = $field->targetModel();
            if (! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]{0,63}$/D', (string) $field->code)
                || preg_match('/^(?:amount|status|state|total|balance|price|payment|tax|discount|currency|company|tenant|branch|id)(?:_|$)/i', $field->code)
                || (! $field->exists && (Schema::hasColumn($target->getTable(), $field->code) || method_exists($target, $field->code)))) {
                throw ValidationException::withMessages(['code' => __('fields::filament/resources/field.reserved')]);
            }

            if (! in_array($field->type, ['text', 'textarea', 'select', 'radio', 'checkbox', 'toggle', 'checkbox_list', 'datetime', 'editor', 'markdown', 'color'], true)
                || ($field->type === 'text' && ! in_array($field->input_type ?? 'text', ['text', 'numeric', 'integer', 'email', 'tel', 'url', 'color', 'password'], true))) {
                throw ValidationException::withMessages(['type' => __('fields::filament/resources/field.locked')]);
            }

            if ($field->is_visible === false || $field->input_type === 'password') {
                $field->use_in_table = false;
                $field->allow_export = false;
            }

            if (! $field->exists || $field->isDirty()) {
                $field->definition_version = (int) $field->getRawOriginal('definition_version') + 1;
            }
        });

        $flush = fn () => static::flushCustomizableCache();

        static::forceDeleting(fn (): bool => false);
        static::saved($flush);
        static::deleted($flush);
        static::restored($flush);
    }

    /**
     * Get the custom fields applying to the given model.
     */
    public function targetModel(): Model
    {
        $model = $this->customizable_type;
        if (! is_string($model) || ! is_subclass_of($model, Model::class)
            || ! in_array(HasCustomFields::class, class_uses_recursive($model), true)) {
            throw ValidationException::withMessages(['customizable_type' => __('fields::filament/resources/field.reserved')]);
        }

        return new $model;
    }

    public function canExportValue(): bool
    {
        return ! $this->trashed() && $this->is_visible && $this->allow_export && $this->input_type !== 'password';
    }

    public static function forCustomizable(string $model): Collection
    {
        $key = (tenant('id') ?? 'central').'|'.$model;

        return static::$customizableCache[$key] ??= static::withTrashed()
            ->whereIn('customizable_type', static::customizableTypes($model))
            ->get();
    }

    /**
     * Forget the resolved custom fields.
     */
    public static function flushCustomizableCache(?string $model = null): void
    {
        if ($model === null) {
            static::$customizableCache = [];

            return;
        }

        unset(static::$customizableCache[(tenant('id') ?? 'central').'|'.$model]);
    }

    /**
     * Resolve a model and its parent classes as customizable types.
     */
    public static function customizableTypes(string $model): array
    {
        $types = [$model];

        foreach (class_parents($model) as $parent) {
            if ($parent === Model::class) {
                break;
            }

            $types[] = $parent;
        }

        return $types;
    }
}
