<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite doesn't support dropping columns with foreign keys easily
        // We need to recreate the table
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
