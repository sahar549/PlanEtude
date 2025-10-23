<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ecues', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20);
            $table->string('titre', 100);
            $table->foreignId('semestre_id')->constrained('semestres');
           $table->foreignId('ue_id')->constrained('ues');

            $table->foreignId('valide_par')->constrained('users');
            $table->foreignId('gere_par')->constrained('users');
            $table->float('hc')->nullable();
            $table->float('htd')->nullable();
            $table->float('htp')->nullable();
            $table->float('credit_ecu')->nullable();
            $table->float('coef_ecu')->nullable();
            $table->float('credit_ue')->nullable();
            $table->float('coef_ue')->nullable();
            $table->string('regime', 10)->nullable();
            $table->string('moyenne_formula')->nullable();
            $table->string('methode_eval')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ecues');
    }
};

