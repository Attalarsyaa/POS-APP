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
       Schema::create('transactions', function (Blueprint $table) {
           $table->id();
           $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
           $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
           $table->string('transaction_number')->unique();
           $table->enum('payment_method', ['cash', 'credit_card', 'debit_card', 'check', 'transfer'])->default('cash');
           $table->decimal('subtotal', 12, 2);
           $table->decimal('tax', 12, 2)->default(0);
           $table->decimal('discount', 12, 2)->default(0);
           $table->decimal('total', 12, 2);
           $table->decimal('amount_paid', 12, 2)->default(0);
           $table->decimal('change', 12, 2)->default(0);
           $table->enum('status', ['draft', 'completed', 'cancelled', 'refunded'])->default('completed');
           $table->text('notes')->nullable();
           $table->timestamps();
           $table->softDeletes();
       });
   }
   /**
    * Reverse the migrations.
    */
   public function down(): void
   {
       Schema::dropIfExists('transactions');
   }
};
