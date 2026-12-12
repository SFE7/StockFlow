<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('sku', 100)->unique();
                $table->foreignId('category_id')->constrained()->restrictOnDelete();
                $table->integer('quantity')->default(0);
                $table->integer('min_stock')->default(5);
                $table->decimal('price', 10, 2);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'description')) {
                    $table->text('description')->nullable();
                }

                if (! Schema::hasColumn('products', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'description')) {
                    $table->dropColumn('description');
                }

                if (Schema::hasColumn('products', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
