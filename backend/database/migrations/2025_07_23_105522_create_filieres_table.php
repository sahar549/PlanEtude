<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20);
            $table->string('nom', 100);
            $table->string('niveau', 50);
            $table->foreignId('admin_id')->nullable()->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->unique('code');
        });
    }

    public function down()
    {
        Schema::dropIfExists('filieres');
    }
};
