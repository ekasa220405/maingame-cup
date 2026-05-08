<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('maingame_data', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); 
            $table->longText('content');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('maingame_data'); }
};