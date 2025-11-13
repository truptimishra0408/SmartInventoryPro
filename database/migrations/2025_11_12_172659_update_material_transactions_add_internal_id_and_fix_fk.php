<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key
        Schema::table('material_transactions', fn($table) => $table->dropForeign(['material_id']));

        // Rename txn_date → transaction_date
        Schema::table('material_transactions', fn($table) => $table->renameColumn('txn_date', 'transaction_date'));

        // Add internal_inward_id (unique, nullable, after id)
        Schema::table('material_transactions', fn($table) => $table->string('internal_inward_id', 20)->unique()->after('id')->nullable());

        // Re-add foreign key with RESTRICT
        Schema::table('material_transactions', fn($table) => $table->foreign('material_id')->references('id')->on('materials')->onDelete('restrict'));

        // Fill internal_inward_id: TXN-000001, TXN-000002...
        DB::table('material_transactions')
            ->whereNull('internal_inward_id')
            ->orWhere('internal_inward_id', '')
            ->orderBy('id')
            ->chunkById(100, function ($txns) {
                foreach ($txns as $txn) {
                    DB::table('material_transactions')
                        ->where('id', $txn->id)
                        ->update(['internal_inward_id' => 'TXN-' . str_pad($txn->id, 6, '0', STR_PAD_LEFT)]);
                }
            });
    }

    public function down(): void
    {
        // Drop current foreign key
        Schema::table('material_transactions', fn($table) => $table->dropForeign(['material_id']));

        // Drop internal_inward_id + unique index
        Schema::table('material_transactions', function (Blueprint $table) {
            $table->dropUnique(['internal_inward_id']);
            $table->dropColumn('internal_inward_id');
        });

        // Revert column name
        Schema::table('material_transactions', fn($table) => $table->renameColumn('transaction_date', 'txn_date'));

        // Re-add foreign key with CASCADE
        Schema::table('material_transactions', fn($table) => $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade'));
    }
};