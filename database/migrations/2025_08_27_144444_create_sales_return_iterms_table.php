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
        Schema::create('sales_return_iterms', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->unsignedBigInteger('sales_return_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('discount', 10 , 2)->default (0);
            $table->decimal('shipping', 10 , 2)->default (0.0);
            $table->enum('status', ['Return', 'Pending' , 'Ordered' ] ) ->default ('Pending');
            $table->text('note') ->nullable();
            $table->decimal('grand_total', 15 , 2);
            $table->decimal('paid amount', 10 , 2) ->default (0);
            $table->decimal('due_amount', 10 , 2)->default ();
            $table->decimal('full_paid') ->nullable ();
            $table->timestamps();
            //foreign
            $table->foreign('sales_return_id')->references('id')->on('sales_returns')->onDelete('cascade');
            $table->foreign('product_id') ->references ('id') ->on('products' )->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_return_iterms');
    }
};
