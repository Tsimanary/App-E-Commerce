<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('achats', function (Blueprint $table) {
        $table->string('stripe_payment_id')->nullable();
        $table->decimal('amount_paid', 8, 2)->nullable();
    });
}

public function down()
{
    Schema::table('achats', function (Blueprint $table) {
        $table->dropColumn('stripe_payment_id');
        $table->dropColumn('amount_paid');
    });
}

};
