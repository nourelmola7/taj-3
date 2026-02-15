<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_site_id')->constrained('sites')->onDelete('cascade');
            $table->foreignId('to_site_id')->constrained('sites')->onDelete('cascade');
            $table->string('status', 20)->default('pending');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_transfers');
    }
};
