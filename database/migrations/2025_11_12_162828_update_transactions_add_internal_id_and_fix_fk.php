<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('material_transactions', 'internal_inward_id')) {
                $table->string('internal_inward_id', 20)->unique()->after('id')->nullable();
            }
            if (Schema::hasColumn('material_transactions', 'txn_date')) {
                $table->renameColumn('txn_date', 'transaction_date');
            }
            try {
                $table->dropForeign(['material_id']);
            } catch (\Exception $e) {}
        });

        Schema::table('material_transactions', function (Blueprint $table) {
            $table->foreign('material_id')
                  ->references('id')
                  ->on('materials')
                  ->onDelete('restrict');
        });

        $txns = \DB::table('material_transactions')
            ->whereNull('internal_inward_id')
            ->orWhere('internal_inward_id', '')
            ->get();

        foreach ($txns as $txn) {
            \DB::table('material_transactions')
                ->where('id', $txn->id)
                ->update(['internal_inward_id' => 'TXN-' . str_pad($txn->id, 6, '0', STR_PAD_LEFT)]);
        }
    }

    public function down(): void
    {
        Schema::table('material_transactions', function (Blueprint $table) {
            try { $table->dropForeign(['material_id']); } catch (\Exception $e) {}
            if (Schema::hasColumn('material_transactions', 'internal_inward_id')) {
                $table->dropColumn('internal_inward_id');
            }
            if (Schema::hasColumn('material_transactions', 'transaction_date')) {
                $table->renameColumn('transaction_date', 'txn_date');
            }
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
        });
    }
};