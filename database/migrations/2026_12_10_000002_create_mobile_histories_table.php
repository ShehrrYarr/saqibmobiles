<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMobileHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('mobile_histories', function (Blueprint $table) {
            // Explicit so foreign keys + transactions work even if the server default is MyISAM
            $table->engine = 'InnoDB';
            $table->id();
            $table->unsignedBigInteger('mobile_id');
            $table->string('event', 20); // added | sold | restored

            // Who did it (user_id may be null for backfilled rows; name is kept as text)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('performed_by_name')->nullable();

            // Buyer for "sold"; previous buyer for "restored"
            $table->string('customer_name')->nullable();

            $table->decimal('cost_price', 12, 2)->nullable();
            $table->decimal('selling_price', 12, 2)->nullable();
            // Prices before a restore
            $table->decimal('old_cost_price', 12, 2)->nullable();
            $table->decimal('old_selling_price', 12, 2)->nullable();

            // Availability the mobile ended up with after this event
            $table->string('availability', 20)->nullable();

            $table->timestamp('occurred_at')->nullable();
            $table->boolean('is_backfilled')->default(false);
            $table->timestamps();

            $table->index(['mobile_id', 'occurred_at']);
            $table->foreign('mobile_id')->references('id')->on('mobiles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mobile_histories');
    }
}
