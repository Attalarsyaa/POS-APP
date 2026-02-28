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
       Schema::create('customers', function (Blueprint $table) {
           $table->id();
           $table->string('name');
           $table->string('email')->unique()->nullable();
           $table->string('phone')->unique()->nullable();
           $table->text('address')->nullable();
           $table->string('city')->nullable();
           $table->string('province')->nullable();
           $table->string('postal_code')->nullable();
           $table->decimal('credit_limit', 12, 2)->default(0);
           $table->decimal('outstanding_balance', 12, 2)->default(0);
           $table->enum('customer_type', ['retail', 'wholesale'])->default('retail');
           $table->boolean('is_active')->default(true);
           $table->timestamps();
           $table->softDeletes();
       });
   }


   /**
    * Reverse the migrations.
    */
   public function down(): void
   {
       Schema::dropIfExists('customers');
   }
};
