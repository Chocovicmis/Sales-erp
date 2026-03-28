<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_leads', 'lead_nature')) {
                $table->string('lead_nature')->nullable()->after('source_of_inquiry');
            }

            if (!Schema::hasColumn('sales_leads', 'budget_range')) {
                $table->string('budget_range')->nullable()->after('budget');
            }

            if (!Schema::hasColumn('sales_leads', 'budget_custom')) {
                $table->decimal('budget_custom', 12, 2)->nullable()->after('budget_range');
            }

            if (!Schema::hasColumn('sales_leads', 'sales_coordinator')) {
                $table->string('sales_coordinator')->nullable()->after('sales_person');
            }

            if (!Schema::hasColumn('sales_leads', 'order_number')) {
                $table->string('order_number')->nullable()->after('lead_status');
            }

            if (!Schema::hasColumn('sales_leads', 'order_value')) {
                $table->decimal('order_value', 12, 2)->nullable()->after('order_number');
            }

            if (!Schema::hasColumn('sales_leads', 'next_followup_date')) {
                $table->date('next_followup_date')->nullable()->after('order_value');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            foreach ([
                'lead_nature',
                'budget_range',
                'budget_custom',
                'sales_coordinator',
                'order_number',
                'order_value',
                'next_followup_date',
            ] as $column) {
                if (Schema::hasColumn('sales_leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};