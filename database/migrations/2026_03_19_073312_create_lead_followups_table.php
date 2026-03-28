<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_followups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sales_lead_id')->constrained('sales_leads')->cascadeOnDelete();

            $table->integer('followup_number')->default(1);
            $table->string('followup_topic')->nullable();
            $table->text('followup_remarks')->nullable();
            $table->date('next_followup_date')->nullable();
            $table->string('meeting_type')->nullable();

            $table->decimal('planned_hours', 8, 2)->nullable();
            $table->decimal('actual_hours', 8, 2)->nullable();

            $table->string('status')->default('Open');
            $table->string('action_taken')->nullable();

            $table->string('order_number')->nullable();
            $table->decimal('order_value', 12, 2)->nullable();
            $table->string('lost_reason')->nullable();

            $table->string('sales_person')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_followups');
    }
};