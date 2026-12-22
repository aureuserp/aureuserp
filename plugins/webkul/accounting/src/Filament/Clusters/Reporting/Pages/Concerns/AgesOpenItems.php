<?php

namespace Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns;

trait AgesOpenItems
{
    protected function openAmountSql(): string
    {
        return '(accounts_account_move_lines.amount_residual'
            .' + COALESCE((SELECT SUM(pr.amount) FROM accounts_partial_reconciles pr WHERE pr.debit_move_id = accounts_account_move_lines.id AND pr.max_date > ?), 0)'
            .' - COALESCE((SELECT SUM(pr.amount) FROM accounts_partial_reconciles pr WHERE pr.credit_move_id = accounts_account_move_lines.id AND pr.max_date > ?), 0))';
    }

    protected function agingDate(object $line, string $basis): ?string
    {
        return $basis === 'due_date'
            ? ($line->date_maturity ?? $line->invoice_date_due ?? $line->move_date)
            : ($line->invoice_date ?? $line->move_date);
    }
}
