<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            // For SQLite, we need to handle this differently
            DB::statement('BEGIN TRANSACTION');
            
            try {
                // Create a temporary table with the same schema minus user_id
                DB::statement('CREATE TABLE cart_items_temp (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    cart_id INTEGER NOT NULL,
                    product_id INTEGER NOT NULL,
                    quantity INTEGER NOT NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
                    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
                )');
                
                // Copy data from original table
                DB::statement('INSERT INTO cart_items_temp (id, cart_id, product_id, quantity, created_at, updated_at)
                              SELECT id, cart_id, product_id, quantity, created_at, updated_at FROM cart_items');
                
                // Drop original table
                DB::statement('DROP TABLE cart_items');
                
                // Rename temporary table
                DB::statement('ALTER TABLE cart_items_temp RENAME TO cart_items');
                
                DB::statement('COMMIT');
            } catch (Exception $e) {
                DB::statement('ROLLBACK');
                throw $e;
            }
        } else {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropForeignIdFor('user');
                $table->dropColumn('user_id');
            });
        }
    }
};
