<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');         // ឈ្មោះទំនិញ (ខោអាវ, ស្បែកជើង)
        $table->string('category');     // ប្រភេទ
        $table->integer('qty');          // ចំនួនស្តុក
        $table->decimal('price', 15,0); // តម្លៃ
        $table->string('image')->nullable(); // រូបថត
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
