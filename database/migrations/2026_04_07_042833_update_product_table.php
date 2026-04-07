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
        Schema::table('product', function (Blueprint $table) {
            //add new column
            $table->integer('stock')->default(0);
            //change type of price
            $table->decimal('price', 12, 4)->change();
            //rename description column to details
            $table->renameColumn('description', 'details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            //
            $table->dropColumn('stock');
            $table->decimal('price', 10, 2)->change();
            $table->renameColumn('details', 'description');
        });
    }
};
