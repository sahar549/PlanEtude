<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('plans_etude', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained('filieres');
            $table->timestamps();
            
        });
    }

    public function down()
    {
        Schema::dropIfExists('plans_etude');
    }
};
