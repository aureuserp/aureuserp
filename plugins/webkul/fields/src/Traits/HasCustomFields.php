<?php

namespace Webkul\Field\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Webkul\Field\Models\Field;

trait HasCustomFields
{
    /**
     * Boot the trait
     */
    protected static function bootHasCustomFields()
    {
        static::retrieved(fn ($model) => $model->loadCustomFields());

        static::creating(fn ($model) => $model->loadCustomFields());

        static::saving(function ($model): void {
            if ($model->exists && ! $model->isDirty()) {
                return;
            }

            $definitions = $model->getCustomFields();

            foreach ($definitions as $field) {
                $code = $field->code;
                if (($field->trashed() || ! $field->is_visible) && $model->isDirty($code)) {
                    throw ValidationException::withMessages([$code => __('fields::filament/resources/field.reserved')]);
                }

                if ($field->trashed() || ! $field->is_visible || ($model->exists && ! $model->isDirty($code))) {
                    continue;
                }

                $checks = collect($field->form_settings['validations'] ?? [])->keyBy('validation');
                $rules = [$checks->has('required') ? 'required' : 'nullable'];
                $many = $field->type === 'checkbox_list' || ($field->type === 'select' && $field->is_multiselect);
                $rules[] = match ($field->type) {
                    'checkbox', 'toggle'               => 'boolean',
                    'datetime'                         => 'date',
                    'select', 'radio', 'checkbox_list' => $many ? 'array' : Rule::in($field->options ?? []),
                    'text'                             => match ($field->input_type) {
                        'integer', 'numeric', 'email', 'url' => $field->input_type,
                        default                              => 'string',
                    },
                    default => 'string',
                };
                foreach (['minLength' => 'min', 'maxLength' => 'max', 'minValue' => 'min', 'maxValue' => 'max'] as $name => $rule) {
                    if (is_numeric($checks->get($name)['value'] ?? null)) {
                        $rules[] = $rule.':'.$checks->get($name)['value'];
                    }
                }

                $validation = [$code => $rules];
                if ($many) {
                    $validation[$code.'.*'] = ['distinct', Rule::in($field->options ?? [])];
                }

                Validator::make([$code => $model->getAttribute($code)], $validation, [], [$code => $field->name])->validate();
            }
        });

        static::updating(fn ($model) => $model->loadCustomFields());
    }

    /**
     * Fill the model with an array of attributes.
     */
    public function fill(array $attributes): static
    {
        $this->loadCustomFields();

        return parent::fill($attributes);
    }

    /**
     * Load and merge custom fields into the model.
     */
    protected function loadCustomFields()
    {
        $customFields = $this->getCustomFields();

        $this->makeHidden($customFields->filter(fn (Field $field): bool => $field->trashed() || ! $field->is_visible || $field->input_type === 'password')->pluck('code')->all());
        $customFields = $customFields->reject(fn (Field $field): bool => $field->trashed() || ! $field->is_visible);
        $this->mergeFillable($customFields->pluck('code')->all());

        $this->mergeCasts($customFields);
    }

    /**
     * Get all custom fields for this model.
     */
    protected function getCustomFields()
    {
        try {
            return Field::forCustomizable(static::class);
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '42S02' && str_contains($exception->getMessage(), 'custom_fields')) {
                return new Collection;
            }

            throw $exception;
        }
    }

    /**
     * Restrict serialized custom values to the explicit export list.
     */
    public function toArray(): array
    {
        $data = parent::toArray();
        foreach ($this->getCustomFields() as $field) {
            if (! $field->canExportValue()) {
                unset($data[$field->code]);
            }
        }

        return $data;
    }

    public function mergeFillable(array $attributes): void
    {
        $this->fillable = array_unique(array_merge($this->fillable, $attributes));
    }

    /**
     * Add custom fields to fillable
     *
     * @param  array  $casts
     * @return $this
     */
    public function mergeCasts($attributes)
    {
        if (is_array($attributes)) {
            parent::mergeCasts($attributes);

            return $attributes;
        }

        foreach ($attributes as $attribute) {
            match ($attribute->type) {
                'select'        => $this->casts[$attribute->code] = $attribute->is_multiselect ? 'array' : 'string',
                'checkbox'      => $this->casts[$attribute->code] = 'boolean',
                'toggle'        => $this->casts[$attribute->code] = 'boolean',
                'checkbox_list' => $this->casts[$attribute->code] = 'array',
                default         => $this->casts[$attribute->code] = 'string',
            };
        }

        return $this;
    }
}
