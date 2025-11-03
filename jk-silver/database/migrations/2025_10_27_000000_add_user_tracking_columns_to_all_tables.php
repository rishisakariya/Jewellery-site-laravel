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
        $tables = [
            'users',
            'categories',
            'products',
            'banners',
            'cart_items',
            'wishlists',
            'product_images',
            'orders',
            'order_items',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Add created_by column after created_at
                    if (!Schema::hasColumn($tableName, 'created_by')) {
                        $table->foreignId('created_by')->nullable()->after('created_at')->constrained('users')->nullOnDelete();
                    }
                    
                    // Add updated_by column after updated_at
                    if (!Schema::hasColumn($tableName, 'updated_by')) {
                        $table->foreignId('updated_by')->nullable()->after('updated_at')->constrained('users')->nullOnDelete();
                    }
                    
                    // Add deleted_at column for soft deletes (after updated_by)
                    if (!Schema::hasColumn($tableName, 'deleted_at')) {
                        $table->softDeletes();
                    }
                    
                    // Add deleted_by column after deleted_at
                    if (!Schema::hasColumn($tableName, 'deleted_by')) {
                        $table->foreignId('deleted_by')->nullable()->after('deleted_at')->constrained('users')->nullOnDelete();
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'users',
            'categories',
            'products',
            'banners',
            'cart_items',
            'wishlists',
            'product_images',
            'orders',
            'order_items',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'created_by')) {
                        $table->dropForeign(['created_by']);
                        $table->dropColumn('created_by');
                    }
                    
                    if (Schema::hasColumn($tableName, 'updated_by')) {
                        $table->dropForeign(['updated_by']);
                        $table->dropColumn('updated_by');
                    }
                    
                    if (Schema::hasColumn($tableName, 'deleted_by')) {
                        $table->dropForeign(['deleted_by']);
                        $table->dropColumn('deleted_by');
                    }
                    
                    if (Schema::hasColumn($tableName, 'deleted_at')) {
                        $table->dropColumn('deleted_at');
                    }
                });
            }
        }
    }
};
