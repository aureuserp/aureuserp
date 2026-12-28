<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('accounts_journals')) {
            return;
        }

        $invalidIds = DB::table('accounts_journals')
            ->whereNotNull('color')
            ->get(['id', 'color'])
            ->reject(fn ($journal) => preg_match('/^#(?:(?:[0-9a-f]{3}){1,2}|(?:[0-9a-f]{4}){1,2})$/i', $journal->color))
            ->pluck('id');

        foreach ($invalidIds->chunk(500) as $ids) {
            DB::table('accounts_journals')->whereIn('id', $ids)->update(['color' => null]);
        }
    }

    public function down(): void {}
};
