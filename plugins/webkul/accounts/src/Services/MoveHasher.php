<?php

namespace Webkul\Account\Services;

use Webkul\Account\Models\Journal;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\MoveLine;

class MoveHasher
{
    public function secure(Move $move): void
    {
        if (filled($move->inalterable_hash)) {
            return;
        }

        $journal = Journal::withoutGlobalScopes()
            ->whereKey($move->journal_id)
            ->lockForUpdate()
            ->first();

        if (! $journal?->restrict_mode_hash_table) {
            return;
        }

        $previous = $this->securedMoves($journal->id)
            ->orderByDesc('secure_sequence_number')
            ->first();

        $move->secure_sequence_number = ($previous?->secure_sequence_number ?? 0) + 1;

        $move->inalterable_hash = $this->computeHash($move, $previous?->inalterable_hash ?? '');

        $move->saveQuietly();
    }

    public function isSecured(Move $move): bool
    {
        return filled($move->inalterable_hash);
    }

    public function findFirstAlteredMove(Journal $journal): ?Move
    {
        $previousHash = '';

        foreach ($this->securedMoves($journal->id)->orderBy('secure_sequence_number')->cursor() as $move) {
            if (! hash_equals($move->inalterable_hash, $this->computeHash($move, $previousHash))) {
                return $move;
            }

            $previousHash = $move->inalterable_hash;
        }

        return null;
    }

    public function computeHash(Move $move, string $previousHash): string
    {
        return hash('sha256', $previousHash.json_encode($this->hashedValues($move)));
    }

    protected function securedMoves(int $journalId)
    {
        return Move::withoutGlobalScopes()
            ->where('journal_id', $journalId)
            ->whereNotNull('inalterable_hash');
    }

    protected function hashedValues(Move $move): array
    {
        $lines = MoveLine::withoutGlobalScopes()
            ->where('move_id', $move->id)
            ->orderBy('id')
            ->get()
            ->map(fn (MoveLine $line): array => [
                'account_id'      => $line->account_id,
                'partner_id'      => $line->partner_id,
                'debit'           => $this->amount($line->debit),
                'credit'          => $this->amount($line->credit),
                'amount_currency' => $this->amount($line->amount_currency),
                'currency_id'     => $line->currency_id,
            ])
            ->all();

        return [
            'secure_sequence_number' => $move->secure_sequence_number,
            'name'                   => $move->name,
            'move_type'              => $move->move_type?->value,
            'date'                   => $move->date?->toDateString(),
            'invoice_date'           => $move->invoice_date?->toDateString(),
            'journal_id'             => $move->journal_id,
            'company_id'             => $move->company_id,
            'partner_id'             => $move->partner_id,
            'currency_id'            => $move->currency_id,
            'lines'                  => $lines,
        ];
    }

    protected function amount($value): string
    {
        return number_format((float) $value, 4, '.', '');
    }
}
