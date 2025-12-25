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
         Schema::create('mouvements', function (Blueprint $table) {
            $table->bigIncrements("id_mouvement")->autoIncrement();
            $table->enum('Type_mouvement', ['En stock', 'Affecté', 'En panne', 'En réparation', 'Hors service']);
            $table->string('Description_mouvement');
            $table->date('Date_mouvement');
            $table->unsignedBigInteger('id_equipement');
            $table->foreign('id_equipement')->references('id_equipement')->on('equipements')->onDelete('cascade');
            $table->unsignedBigInteger('id_departement');
            $table->foreign('id_departement')->references('id_departement')->on('departements')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements');
    }
};
