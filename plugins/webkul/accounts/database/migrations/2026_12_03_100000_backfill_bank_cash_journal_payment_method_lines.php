<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $methods = DB::table('accounts_payment_methods')
            ->where('code', 'manual')
            ->get(['id', 'name']);

        $journalIds = DB::table('accounts_journals')
            ->whereIn('type', ['bank', 'cash'])
            ->whereNotIn('id', DB::table('accounts_payment_method_lines')->whereNotNull('journal_id')->select('journal_id'))
            ->pluck('id');

        foreach ($journalIds as $journalId) {
            foreach ($methods as $method) {
                DB::table('accounts_payment_method_lines')->insert([
                    'journal_id'        => $journalId,
                    'payment_method_id' => $method->id,
                    'name'              => $method->name,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }
        }
    }

    public function down(): void {}
};
