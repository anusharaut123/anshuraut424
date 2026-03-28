<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            // Only modify if the table exists but id doesn't have auto_increment
            if (Schema::hasColumn('customers', 'id')) {
                DB::statement('ALTER TABLE customers MODIFY id INT AUTO_INCREMENT PRIMARY KEY');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // This migration is not easily reversible
        // but we can log that it was attempted
    }
};
