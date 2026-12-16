<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['in', 'out', 'adjustment']);
            $table->integer('quantity');
            $table->string('reference_no')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at'], 'st_type_created_index');
            $table->foreign('product_id', 'st_product_fk')
                ->references('id')->on('products')->cascadeOnDelete();
            $table->foreign('supplier_id', 'st_supplier_fk')
                ->references('id')->on('suppliers')->nullOnDelete();
            $table->foreign('user_id', 'st_user_fk')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
