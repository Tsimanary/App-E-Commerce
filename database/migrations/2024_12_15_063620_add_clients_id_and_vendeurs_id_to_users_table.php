<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('clients_id')->nullable()->after('id');
            $table->unsignedBigInteger('vendeurs_id')->nullable()->after('clients_id');

            // Ajoutez les clés étrangères si nécessaire
            $table->foreign('clients_id')->references('id')->on('clients')->onDelete('set null');
            $table->foreign('vendeurs_id')->references('id')->on('vendeurs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['clients_id']);
            $table->dropForeign(['vendeurs_id']);
            $table->dropColumn('clients_id');
            $table->dropColumn('vendeurs_id');
        });
    }
};
