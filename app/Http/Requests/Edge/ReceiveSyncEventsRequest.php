<?php

namespace App\Http\Requests\Edge;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class ReceiveSyncEventsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'events'                     => ['required', 'array', 'min:1', 'max:'.config('edge.max_sync_batch_size', 100)],
            'events.*.event_id'          => ['required', 'uuid', 'distinct'],
            'events.*.aggregate_type'    => ['required', 'string', 'max:100'],
            'events.*.aggregate_id'      => ['required', 'string', 'max:100'],
            'events.*.aggregate_version' => ['required', 'integer', 'min:1'],
            'events.*.event_type'        => ['required', 'string', 'max:150'],
            'events.*.schema_version'    => ['required', 'integer', 'min:1', 'max:65535'],
            'events.*.occurred_at'       => ['required', 'date'],
            'events.*.payload'           => ['required', 'array'],
        ];
    }

    /** @return list<callable(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            foreach ($this->input('events', []) as $index => $event) {
                if ($event['event_type'] !== 'shift.closed' || ! array_key_exists('required_event_ids', $event['payload'])) {
                    continue;
                }

                $dependencies = $event['payload']['required_event_ids'];
                $field = "events.{$index}.payload.required_event_ids";

                if (! is_array($dependencies) || ! array_is_list($dependencies) || count($dependencies) > 10000) {
                    $validator->errors()->add($field, 'The closing event dependencies must be a list of up to 10000 event identifiers.');

                    continue;
                }

                foreach ($dependencies as $dependency) {
                    if (! is_string($dependency) || ! Str::isUuid($dependency) || $dependency === $event['event_id']) {
                        $validator->errors()->add($field, 'A closing event dependency is not a valid preceding event identifier.');

                        break;
                    }
                }
            }
        }];
    }
}
