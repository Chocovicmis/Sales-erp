<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_leads', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_number')->unique();
            $table->string('source_of_inquiry')->nullable();
            $table->string('client_type')->nullable();
            $table->string('lead_type')->nullable();
            $table->string('client_name')->nullable();
            $table->string('company_name')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('city')->nullable();
            $table->string('event_name')->nullable();
            $table->string('requirement_type')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('budget', 12, 2)->nullable();
            $table->date('date_of_event')->nullable();
            $table->text('details_remarks')->nullable();

            $table->string('sales_person')->nullable();
            $table->string('sales_coordinator')->nullable();

            $table->string('lead_stage')->default('New');
            $table->string('lead_status')->default('Open');
            $table->integer('lead_score')->default(0);

            $table->string('order_number')->nullable();
            $table->decimal('order_value', 12, 2)->nullable();
            $table->string('lost_reason')->nullable();

            $table->integer('followup_count')->default(0);
            $table->timestamp('last_followup_at')->nullable();
            $table->date('next_followup_date')->nullable();
            $table->boolean('is_overdue')->default(false);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_leads');
    }
};