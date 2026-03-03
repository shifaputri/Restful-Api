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
        // MongoDB doesn't require explicit schema, but we can create the collection
        // by just using the model. This migration is for reference.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // For MongoDB, we just drop the collection reference
    }
};
