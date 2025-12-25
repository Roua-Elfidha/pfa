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
        Schema::create('personnels', function (Blueprint $table) {
            $table->bigIncrements("id_personnel");
            $table->integer('Matricule');
            $table->string('Nom');
            $table->string('Prenom');
            $table->string('email');
            $table->string('password');
            $table->string('Telephone');
            $table->string('Position');
            $table->enum('role', ['admin','personnel_it'])->default('personnel_it');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PERSONNEL');
    }
};
