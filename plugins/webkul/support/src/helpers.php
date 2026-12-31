<?php

use ArPHP\I18N\Arabic;
use Carbon\Carbon;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Webkul\Security\Settings\CurrencySettings;
use Webkul\Support\Database\Dialects\DatabaseDialect;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;
use Webkul\Support\Services\CompanyContext;
use Webkul\Support\SettingsRegistry;
use Webkul\Support\SupportServiceProvider;

if (! function_exists('seed_rows')) {
    function seed_rows(string $table, array $rows, string $key = 'id', array $preserved = ['name']): void
    {
        foreach ($rows as $row) {
            $query = DB::table($table)->where($key, $row[$key]);

            if ($query->exists()) {
                $query->update(Arr::except($row, [...$preserved, $key, 'created_at']));

                continue;
            }

            DB::table($table)->insert($row);
        }
    }
}

if (! function_exists('settings')) {
    function settings(string $settings): object
    {
        return app(SettingsRegistry::class)->get($settings);
    }
}

if (! function_exists('default_currency_code')) {
    /**
     * The ISO code money amounts are displayed in when no currency is given.
     */
    function default_currency_code(): string
    {
        return once(function (): string {
            try {
                $currencyId = settings(CurrencySettings::class)->default_currency_id;

                $code = $currencyId ? Currency::find($currencyId)?->code : null;
            } catch (Throwable) {
                $code = null;
            }

            return $code ?: config('app.currency') ?: 'USD';
        });
    }
}

if (! function_exists('default_currency_id')) {
    /**
     * The id of the currency amounts are stored in when no currency is given.
     */
    function default_currency_id(): ?int
    {
        return once(function (): ?int {
            try {
                $currencyId = settings(CurrencySettings::class)->default_currency_id;
            } catch (Throwable) {
                $currencyId = null;
            }

            return $currencyId ?: Currency::findByCode(default_currency_code())?->id;
        });
    }
}

if (! function_exists('db_dialect')) {
    function db_dialect(): DatabaseDialect
    {
        return app(DatabaseDialect::class);
    }
}

if (! function_exists('money')) {
    function money(float|Closure $amount, string|Closure|null $currency = null, int $divideBy = 0, string|Closure|null $locale = null): string
    {
        $amount = $amount instanceof Closure ? $amount() : $amount;

        $currency = $currency instanceof Closure ? $currency() : ($currency ?? default_currency_code());

        $locale = $locale instanceof Closure ? $locale() : $locale;

        if ($divideBy > 0) {
            $amount /= $divideBy;
        }

        return Number::currency($amount, $currency, number_locale($locale));
    }

    if (! function_exists('random_color')) {
        function random_color(string $type = 'hex'): string
        {
            return match (strtolower($type)) {
                'rgb' => sprintf(
                    'rgb(%d, %d, %d)',
                    random_int(0, 255),
                    random_int(0, 255),
                    random_int(0, 255)
                ),

                'rgba' => sprintf(
                    'rgba(%d, %d, %d, %.2f)',
                    random_int(0, 255),
                    random_int(0, 255),
                    random_int(0, 255),
                    random_int(0, 100) / 100
                ),

                'hsl' => sprintf(
                    'hsl(%d, %d%%, %d%%)',
                    random_int(0, 360),
                    random_int(30, 100),
                    random_int(20, 80)
                ),

                'hex' => sprintf(
                    '#%02X%02X%02X',
                    random_int(0, 255),
                    random_int(0, 255),
                    random_int(0, 255)
                ),

                default => throw new InvalidArgumentException(
                    'Invalid color type. Use: hex, rgb, rgba, or hsl'
                ),
            };
        }
    }
}

if (! function_exists('number_locale')) {
    function number_locale(?string $locale = null): string
    {
        if (SupportServiceProvider::isRtl()) {
            return 'en';
        }

        $locale ??= app()->getLocale();

        return str_contains($locale, '-u-nu-') ? $locale : $locale.'-u-nu-latn';
    }
}

if (! function_exists('format_number')) {
    function format_number(float|int|string|null $value, int $decimals = 2, ?string $locale = null): string
    {
        return (string) Number::format((float) $value, precision: $decimals, locale: number_locale($locale));
    }
}

if (! function_exists('format_date')) {
    function format_date(DateTimeInterface|string|null $date, string $format = 'll', ?string $locale = null): string
    {
        if (blank($date)) {
            return '';
        }

        return Carbon::parse($date)->locale($locale ?? app()->getLocale())->isoFormat($format);
    }
}

if (! function_exists('prepare_rtl_html')) {
    function prepare_rtl_html(string $html): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');

        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        foreach ($xpath->query('//tr') as $row) {
            $cells = [];

            foreach ($row->childNodes as $child) {
                if (! $child instanceof DOMElement || ! in_array(strtolower($child->nodeName), ['td', 'th'], true)) {
                    continue;
                }

                if ($child->hasAttribute('colspan') || $child->hasAttribute('rowspan')) {
                    continue 2;
                }

                $cells[] = $child;
            }

            for ($i = count($cells) - 1; $i > 0; $i--) {
                $row->insertBefore($cells[$i], $cells[0]);
            }
        }

        if (class_exists(Arabic::class)) {
            $arabic = new Arabic;

            foreach ($xpath->query('//text()[not(ancestor::style) and not(ancestor::script)]') as $node) {
                if (trim($node->nodeValue) === '' || ! preg_match('/\p{Arabic}/u', $node->nodeValue)) {
                    continue;
                }

                $node->nodeValue = $arabic->utf8Glyphs($node->nodeValue, PHP_INT_MAX, false);
            }
        }

        return preg_replace('/<\?xml[^>]*>\s*/', '', $dom->saveHTML());
    }
}

if (! function_exists('format_float_time')) {
    function format_float_time(mixed $state, string $unit = 'minutes'): string
    {
        $value = (float) ($state ?? 0);
        $primary = (int) floor($value);
        $secondary = (int) round(($value - $primary) * 60);

        if ($secondary === 60) {
            $primary++;
            $secondary = 0;
        }

        return sprintf('%02d:%02d', $primary, $secondary);
    }
}

if (! function_exists('parse_float_time')) {
    function parse_float_time(?string $state, string $unit = 'minutes'): string
    {
        if (! is_string($state) || ! preg_match('/^(?<primary>\d+):(?<secondary>\d{2})$/', $state, $matches)) {
            return '60';
        }

        $secondary = (int) $matches['secondary'];

        if ($secondary > 59) {
            return '60';
        }

        $primary = (int) $matches['primary'];

        return (string) ($primary + ($secondary / 60));
    }
}

if (! function_exists('float_is_zero')) {
    function float_is_zero($value, $precisionDigits = null, $precisionRounding = null)
    {
        $epsilon = float_check_precision($precisionDigits, $precisionRounding);

        if ($value == 0.0) {
            return true;
        }

        return abs(float_round($value, precisionRounding: $epsilon)) < $epsilon;
    }
}

if (! function_exists('float_compare')) {
    function float_compare($value1, $value2, $precisionDigits = null, $precisionRounding = null)
    {
        $roundingFactor = float_check_precision($precisionDigits, $precisionRounding);

        if ($value1 == $value2) {
            return 0;
        }

        $value1 = float_round($value1, precisionRounding: $roundingFactor);
        $value2 = float_round($value2, precisionRounding: $roundingFactor);

        $delta = $value1 - $value2;

        if (float_is_zero($delta, null, precisionRounding: $roundingFactor)) {
            return 0;
        }

        return $delta < 0.0 ? -1 : 1;
    }
}

if (! function_exists('float_check_precision')) {
    function float_check_precision($precisionDigits = null, $precisionRounding = null)
    {
        if (! is_null($precisionRounding) && is_null($precisionDigits)) {
            if ($precisionRounding <= 0) {
                throw new AssertionError("precision_rounding must be positive, got {$precisionRounding}");
            }
        } elseif (! is_null($precisionDigits) && is_null($precisionRounding)) {
            if (! is_int($precisionDigits) && (float) $precisionDigits != floor($precisionDigits)) {
                throw new AssertionError("precision_digits must be a non-negative integer, got {$precisionDigits}");
            }

            if ($precisionDigits < 0) {
                throw new AssertionError("precision_digits must be a non-negative integer, got {$precisionDigits}");
            }

            $precisionRounding = pow(10, -$precisionDigits);
        } else {
            throw new AssertionError('exactly one of precision_digits and precision_rounding must be specified');
        }

        return $precisionRounding;
    }
}

if (! function_exists('float_round')) {
    function float_round($value, $precisionDigits = null, $precisionRounding = null, $roundingMethod = 'HALF-UP')
    {
        $roundingFactor = float_check_precision($precisionDigits, $precisionRounding);

        if ($roundingFactor == 0 || $value == 0) {
            return 0.0;
        }

        $scaled = $value / $roundingFactor;
        $roundingMethod = strtoupper($roundingMethod);

        // 0.15 / 0.05 gives 2.9999999999999996, which DOWN must not take to 2.
        if (in_array($roundingMethod, ['UP', 'DOWN'], true)) {
            $nearest = round($scaled);

            if (abs($scaled - $nearest) <= abs($scaled) * 4 * PHP_FLOAT_EPSILON) {
                $scaled = $nearest;
            }
        }

        switch ($roundingMethod) {
            case 'HALF-UP':
                $rounded = ($scaled > 0)
                    ? floor($scaled + 0.5)
                    : ceil($scaled - 0.5);
                break;

            case 'HALF-DOWN':
                $rounded = ($scaled > 0)
                    ? ceil($scaled - 0.5)
                    : floor($scaled + 0.5);
                break;

            case 'HALF-EVEN':
                $floor = floor($scaled);
                $diff = abs($scaled - $floor);
                if ($diff == 0.5) {
                    $rounded = ($floor % 2 == 0)
                        ? $floor
                        : $floor + ($scaled > 0 ? 1 : -1);
                } else {
                    $rounded = round($scaled);
                }
                break;

            case 'UP':
                $rounded = ($scaled > 0)
                    ? ceil($scaled)
                    : floor($scaled);
                break;

            case 'DOWN':
                $rounded = ($scaled > 0)
                    ? floor($scaled)
                    : ceil($scaled);
                break;

            default:
                throw new InvalidArgumentException("Unknown rounding method: {$roundingMethod}");
        }

        return $rounded * $roundingFactor;
    }
}

if (! function_exists('make_aware')) {
    function make_aware(Carbon\Carbon $dt): array
    {
        $tz = $dt->getTimezone();

        return [$dt, fn (Carbon\Carbon $val) => $val->clone()->setTimezone($tz)];
    }
}

if (! function_exists('current_company')) {
    function current_company(): ?Company
    {
        return app(CompanyContext::class)->currentCompany();
    }
}

if (! function_exists('current_company_id')) {
    function current_company_id(): ?int
    {
        return app(CompanyContext::class)->currentId();
    }
}

if (! function_exists('owned_by_company')) {
    function owned_by_company($companyId = null): Closure
    {
        $companyId = $companyId ?: current_company_id();

        return function ($query) use ($companyId) {
            $model = $query->getModel();

            if (method_exists($model, 'companyScopeRelation')) {
                $relation = $model->companyScopeRelation();

                return $query
                    ->whereHas($relation, fn ($related) => $related->where('companies.id', $companyId))
                    ->orWhereDoesntHave($relation);
            }

            $column = $model->getTable().'.company_id';

            return $query->whereNull($column)->orWhere($column, $companyId);
        };
    }
}

if (! function_exists('hide_deleted_unless_selected')) {
    function hide_deleted_unless_selected($state = null): Closure
    {
        return function ($query) use ($state) {
            $model = $query->getModel();

            if (! in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
                return $query;
            }

            $query->whereNull($model->getQualifiedDeletedAtColumn());

            $selected = array_values(array_filter(Arr::wrap($state), fn ($value): bool => filled($value)));

            if ($selected !== []) {
                $query->orWhereIn($model->getQualifiedKeyName(), $selected);
            }

            return $query;
        };
    }
}

if (! function_exists('trashed_label_suffix')) {
    function trashed_label_suffix(?Model $record): string
    {
        if (! $record || ! method_exists($record, 'trashed') || ! $record->trashed()) {
            return '';
        }

        return ' '.__('support::support.trashed-suffix');
    }
}

if (! function_exists('is_trashed_option')) {
    function is_trashed_option(?Field $component, mixed $value): bool
    {
        if (! $component instanceof Select || blank($value)) {
            return false;
        }

        $relationship = $component->getRelationship();

        if (! $relationship) {
            return false;
        }

        $keys = trashed_record_keys(
            $relationship->getRelated()::class,
            $component->getQualifiedRelatedKeyNameForRelationship($relationship),
        );

        return isset($keys[(string) $value]);
    }
}

if (! function_exists('trashed_record_keys')) {
    function trashed_record_keys(string $model, string $keyColumn): array
    {
        if (! in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
            return [];
        }

        return once(fn (): array => (new $model)->newQuery()
            ->onlyTrashed()
            ->pluck($keyColumn)
            ->map(fn ($key): string => (string) $key)
            ->flip()
            ->all());
    }
}

if (! function_exists('reapply_company_defaults')) {
    function reapply_company_defaults($component, array $fields): void
    {
        $container = $component->getContainer();

        $prefix = $container->getStatePath();

        $root = $component->getRootContainer();

        foreach ($fields as $field) {
            $path = filled($prefix) ? $prefix.'.'.$field : $field;

            $target = $root->getComponent(
                fn ($candidate) => $candidate instanceof Field
                    && $candidate->getStatePath() === $path,
                withHidden: true,
            );

            $target?->state($target->getDefaultState());
        }
    }
}

if (! function_exists('clear_foreign_company_values')) {
    function clear_foreign_company_values($set, $get, array $fields, $companyId = null): void
    {
        $companyId = $companyId ?: current_company_id();

        foreach ($fields as $field => $model) {
            $state = $get($field);

            if (blank($state)) {
                continue;
            }

            $keyName = (new $model)->getKeyName();

            $allowed = $model::query()
                ->withoutGlobalScopes()
                ->whereKey($state)
                ->where(owned_by_company($companyId))
                ->pluck($keyName)
                ->all();

            if (is_array($state)) {
                $kept = array_values(array_filter($state, fn ($key) => in_array($key, $allowed)));

                if (count($kept) !== count($state)) {
                    $set($field, $kept);
                }

                continue;
            }

            if (! in_array($state, $allowed)) {
                $set($field, null);
            }
        }
    }
}

if (! function_exists('allowed_companies')) {
    function allowed_companies(): Collection
    {
        return app(CompanyContext::class)->allowedCompanies();
    }
}

if (! function_exists('allowed_company_ids')) {
    function allowed_company_ids(): array
    {
        return app(CompanyContext::class)->allowedIds();
    }
}

if (! function_exists('acting_as')) {
    function acting_as(?Authenticatable $actor, Closure $callback): mixed
    {
        if (! $actor) {
            return $callback();
        }

        $guard = Auth::guard();

        $previous = $guard->user();

        $guard->setUser($actor);

        app()->forgetInstance(CompanyContext::class);

        try {
            return $callback();
        } finally {
            $previous ? $guard->setUser($previous) : $guard->forgetUser();

            app()->forgetInstance(CompanyContext::class);
        }
    }
}

if (! function_exists('compact_money')) {
    /**
     * Abbreviate a money amount to a compact, locale-aware form (for example $786K, ₹7.9L, ¥79万).
     */
    function compact_money(float $amount, ?string $currency = null): string
    {
        $currency ??= default_currency_code();

        $locale = config('app.locale');

        if (SupportServiceProvider::isRtl()) {
            $locale = 'en';
        } elseif (! str_contains($locale, '-u-nu-')) {
            $locale .= '-u-nu-latn';
        }

        $formatted = MessageFormatter::formatMessage(
            $locale,
            '{0, number, :: compact-short currency/'.$currency.'}',
            [$amount],
        );

        return $formatted !== false ? $formatted : money($amount, $currency);
    }
}
