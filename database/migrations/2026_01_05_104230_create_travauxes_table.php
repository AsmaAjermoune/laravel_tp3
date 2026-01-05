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
        Schema::create('travauxes', function (Blueprint $table) {
            $table->date("dateDebut")->primary();
            $table->double("duree");
            $table->integer("numArrond");
            $table->foreign("numArrond")->references("numArrond")->on("arrondissements")->onDelete("cascade");
            $table->integer("numLigne");
            $table->foreign("numLigne")->references("numLigne")->on("lignes")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travauxes');
    }
};
