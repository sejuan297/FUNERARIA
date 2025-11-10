<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['persona','mascota'])->default('persona');
            $table->string('name');
            $table->string('relationship')->nullable();
            $table->string('document_type')->nullable();
            $table->string('document_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('species')->nullable(); // para mascotas
            $table->string('breed')->nullable();   // para mascotas
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('family_members');
    }
};
