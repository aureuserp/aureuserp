<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected array $indexes = [
        'accounts_account_moves_type_index'               => ['move_type'],
        'accounts_account_moves_type_state_payment_index' => ['move_type', 'state', 'payment_state'],
        'accounts_account_moves_type_invoice_date_index'  => ['move_type', 'invoice_date'],
        'accounts_account_moves_type_due_date_index'      => ['move_type', 'invoice_date_due'],
        'accounts_account_moves_type_partner_name_index'  => ['move_type', 'invoice_partner_display_name'],
        'accounts_account_moves_type_name_index'          => ['move_type', 'name'],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $name => $columns) {
            if (Schema::hasIndex('accounts_account_moves', $name)) {
                continue;
            }

            Schema::table('accounts_account_moves', function (Blueprint $table) use ($columns, $name) {
                $table->index($columns, $name);
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $name => $columns) {
            if (! Schema::hasIndex('accounts_account_moves', $name)) {
                continue;
            }

            Schema::table('accounts_account_moves', function (Blueprint $table) use ($name) {
                $table->dropIndex($name);
            });
        }
    }
};
