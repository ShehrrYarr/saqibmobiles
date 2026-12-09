<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSellerDetailsToMobilesTable extends Migration
{
    /**
     * The customer/vendor the shop bought the mobile from.
     * (customer_name on mobiles is the buyer when the mobile is sold.)
     */
    public function up()
    {
        Schema::table('mobiles', function (Blueprint $table) {
            $table->string('seller_name')->nullable()->after('customer_name');
            $table->string('seller_phone', 30)->nullable()->after('seller_name');
            $table->text('seller_address')->nullable()->after('seller_phone');
            // JSON array of paths on the "public" disk (max 4)
            $table->text('seller_pictures')->nullable()->after('seller_address');
        });
    }

    public function down()
    {
        Schema::table('mobiles', function (Blueprint $table) {
            $table->dropColumn(['seller_name', 'seller_phone', 'seller_address', 'seller_pictures']);
        });
    }
}
