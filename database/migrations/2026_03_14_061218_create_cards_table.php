<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('cards', function (Blueprint $table) {

        $table->id();

        $table->string('category')->nullable();
        $table->string('exhibition_name')->nullable();
        $table->string('filled_by')->nullable();

        $table->string('card_image')->nullable();

        $table->string('company_name')->nullable();
        $table->string('person_name')->nullable();

        $table->string('contact1')->nullable();
        $table->string('contact2')->nullable();

        $table->string('email')->nullable();
        $table->string('website')->nullable();

        $table->text('address')->nullable();
        $table->text('other_info')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
