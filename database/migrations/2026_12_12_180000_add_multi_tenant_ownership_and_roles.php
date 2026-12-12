<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. User role column (USER / ADMIN)
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('USER')->after('email')->index();
            });
        }

        // 2. Categories: user_id + composite unique (user_id, name)
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (! Schema::hasColumn('categories', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
                }
            });

            $this->dropUniqueIndexIfExists('categories', ['name']);

            if (! $this->hasIndexWithColumns('categories', ['user_id', 'name'], true)) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->unique(['user_id', 'name'], 'categories_user_id_name_unique');
                });
            }
        }

        // 3. Products: user_id + composite unique (user_id, sku)
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
                }
            });

            $this->dropUniqueIndexIfExists('products', ['sku']);

            if (! $this->hasIndexWithColumns('products', ['user_id', 'sku'], true)) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique(['user_id', 'sku'], 'products_user_id_sku_unique');
                });
            }
        }

        // 4. Stock movements: ensure index on (user_id, created_at)
        if (Schema::hasTable('stock_movements')) {
            if (! $this->hasIndexWithColumns('stock_movements', ['user_id', 'created_at'], false)) {
                Schema::table('stock_movements', function (Blueprint $table) {
                    $table->index(['user_id', 'created_at'], 'stock_movements_user_id_created_at_index');
                });
            }
        }

        // 5. System notifications: user_id + index on (user_id, read_at, created_at)
        if (Schema::hasTable('system_notifications')) {
            Schema::table('system_notifications', function (Blueprint $table) {
                if (! Schema::hasColumn('system_notifications', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
                }
            });

            if (! $this->hasIndexWithColumns('system_notifications', ['user_id', 'read_at', 'created_at'], false)) {
                Schema::table('system_notifications', function (Blueprint $table) {
                    $table->index(['user_id', 'read_at', 'created_at'], 'sys_notif_user_read_created_index');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('system_notifications')) {
            Schema::table('system_notifications', function (Blueprint $table) {
                if ($this->hasIndexByName('system_notifications', 'sys_notif_user_read_created_index')) {
                    $table->dropIndex('sys_notif_user_read_created_index');
                }
                if (Schema::hasColumn('system_notifications', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
            });
        }

        if (Schema::hasTable('stock_movements')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                if ($this->hasIndexByName('stock_movements', 'stock_movements_user_id_created_at_index')) {
                    $table->dropIndex('stock_movements_user_id_created_at_index');
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if ($this->hasIndexByName('products', 'products_user_id_sku_unique')) {
                    $table->dropUnique('products_user_id_sku_unique');
                }
                if (Schema::hasColumn('products', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
            });

            if (! $this->hasIndexWithColumns('products', ['sku'], true)) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique('sku');
                });
            }
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if ($this->hasIndexByName('categories', 'categories_user_id_name_unique')) {
                    $table->dropUnique('categories_user_id_name_unique');
                }
                if (Schema::hasColumn('categories', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
            });

            if (! $this->hasIndexWithColumns('categories', ['name'], true)) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->unique('name');
                });
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }

    private function dropUniqueIndexIfExists(string $table, array $columns): void
    {
        foreach (Schema::getIndexes($table) as $index) {
            if (($index['unique'] ?? false) && ! ($index['primary'] ?? false) && $index['columns'] === $columns) {
                $name = $index['name'];
                Schema::table($table, function (Blueprint $blueprint) use ($name) {
                    $blueprint->dropUnique($name);
                });
            }
        }
    }

    private function hasIndexWithColumns(string $table, array $columns, bool $unique): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['columns'] === $columns && (bool) ($index['unique'] ?? false) === $unique) {
                return true;
            }
        }

        return false;
    }

    private function hasIndexByName(string $table, string $name): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if (($index['name'] ?? null) === $name) {
                return true;
            }
        }

        return false;
    }
};
