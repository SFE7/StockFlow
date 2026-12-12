<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type', 50); // low_stock, out_of_stock, movement
                $table->string('title', 160);
                $table->text('message');
                $table->string('severity', 20)->default('info'); // info, warning, danger, success
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('stock_movement_id')->nullable()->constrained()->nullOnDelete();
                $table->timestamp('read_at')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['read_at', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notifications');
    }
};
