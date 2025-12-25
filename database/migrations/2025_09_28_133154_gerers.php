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
         Schema::create('gerers', function (Blueprint $table) {
            $table->bigIncrements("id_gerer");
            $table->unsignedBigInteger('id_personnel');
            $table->foreign('id_personnel')->references('id_personnel')->on('personnels')->onDelete('cascade');
            $table->unsignedBigInteger('id_equipement');
            $table->foreign('id_equipement')->references('id_equipement')->on('equipements')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
