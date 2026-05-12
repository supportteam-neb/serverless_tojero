<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoatOrderAgreementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boat_order_agreement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id'); // boat_order.order_id
            $table->unsignedBigInteger('agreement_form_id'); // agreement_forms.id
            $table->unsignedBigInteger('branding_id');
            $table->enum('user_type', ['dealer', 'customer']);
            $table->unsignedBigInteger('user_id'); // dealer_id or customer_id
            $table->unsignedBigInteger('assigned_by'); // current user id
            $table->timestamp('assigned_at')->useCurrent();

         //   $table->foreign('order_id')->references('order_id')->on('boat_order')->onDelete('cascade');
         //   $table->foreign('agreement_form_id')->references('id')->on('agreement_forms')->onDelete('cascade');
            // user_id foreign key optional: can reference users or customers depending on user_type
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('boat_order_agreement');
    }
}
