<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('platillos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 8, 2);
            $table->string('categoria', 50);
            $table->boolean('disponible')->default(true);
            $table->integer('tiempo_preparacion')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('platillos');
    }
};