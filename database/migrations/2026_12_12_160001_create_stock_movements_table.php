<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type', 10);
                $table->integer('quantity');
                $table->integer('quantity_before')->nullable();
                $table->integer('quantity_after')->nullable();
                $table->text('description')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['product_id', 'created_at']);
            });

            return;
        }

        Schema::table('stock_movements', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_movements', 'quantity_before')) {
                $table->integer('quantity_before')->nullable();
            }

            if (! Schema::hasColumn('stock_movements', 'quantity_after')) {
                $table->integer('quantity_after')->nullable();
            }

            if (! Schema::hasColumn('stock_movements', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_movements')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                if (Schema::hasColumn('stock_movements', 'user_id')) {
                    $table->dropForeign(['user_id']);
                    $table->dropColumn('user_id');
                }

                if (Schema::hasColumn('stock_movements', 'quantity_before')) {
                    $table->dropColumn('quantity_before');
                }

                if (Schema::hasColumn('stock_movements', 'quantity_after')) {
                    $table->dropColumn('quantity_after');
                }
            });
        }
    }
};
