<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ues', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 100);
            $table->string('type', 50);
            $table->foreignId('plan_etude_id')->constrained('plans_etude');
             $table->foreignId('semestre_id')->constrained('semestres');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ues');
    }
};
