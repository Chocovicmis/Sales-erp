<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lead_followups', function (Blueprint $table) {
            if (!Schema::hasColumn('lead_followups', 'lead_stage')) {
                $table->string('lead_stage')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'followup_topic')) {
                $table->string('followup_topic')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'meeting_mode')) {
                $table->string('meeting_mode')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'lost_reason')) {
                $table->string('lost_reason')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'order_number')) {
                $table->string('order_number')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'order_value')) {
                $table->decimal('order_value', 12, 2)->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'next_followup_date')) {
                $table->date('next_followup_date')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'current_view_status')) {
                $table->string('current_view_status')->nullable();
            }

            if (!Schema::hasColumn('lead_followups', 'remarks')) {
                $table->text('remarks')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lead_followups', function (Blueprint $table) {
            foreach ([
                'lead_stage',
                'followup_topic',
                'meeting_mode',
                'lost_reason',
                'order_number',
                'order_value',
                'next_followup_date',
                'current_view_status',
                'remarks',
            ] as $column) {
                if (Schema::hasColumn('lead_followups', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};