<?php

namespace Webkul\Account\Services;

use Webkul\Account\Contracts\PostingValidator;
use Webkul\Account\Enums\PostingError;
use Webkul\Account\Exceptions\PostingException;
use Webkul\Account\Models\Company;
use Webkul\Account\Support\Posting\PostingContext;
use Webkul\Security\Models\User;

class LockDateValidator implements PostingValidator
{
    public const ADVISER_PERMISSION = 'page_accounting_manage_lock_dates';

    public function validate(PostingContext $context): void
    {
        $company = Company::withoutGlobalScopes()->find($context->move->company_id);

        if (! $company) {
            return;
        }

        $lockDate = $company->lockDateFor($this->isAdviser($context->userId));

        if (! $lockDate || $context->date->greaterThan($lockDate)) {
            return;
        }

        throw new PostingException(PostingError::PERIOD_LOCKED, [
            'date'      => $context->date->toDateString(),
            'lock_date' => $lockDate->toDateString(),
        ]);
    }

    protected function isAdviser(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return (bool) User::find($userId)?->can(self::ADVISER_PERMISSION);
    }
}
