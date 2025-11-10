<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('plan', ['basico','estandar','premium'])->default('basico');
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->date('started_at')->nullable();
            $table->date('canceled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
