<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->string('name', 100)->unique(); $table->text('description')->nullable(); $table->timestamps();
        });
        Schema::create('locations', function (Blueprint $table) {
            $table->id(); $table->string('name', 120)->unique(); $table->text('description')->nullable(); $table->timestamps();
        });
        Schema::create('assets', function (Blueprint $table) {
            $table->id(); $table->string('code', 50)->unique(); $table->string('name', 150);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(0); $table->string('unit', 30)->default('unit');
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->date('acquisition_date')->nullable(); $table->string('source', 150)->nullable();
            $table->text('description')->nullable(); $table->timestamps();
        });
        Schema::create('asset_transactions', function (Blueprint $table) {
            $table->id(); $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['masuk', 'keluar']); $table->unsignedInteger('quantity');
            $table->date('transaction_date'); $table->text('note')->nullable(); $table->timestamps();
        });
        Schema::create('loans', function (Blueprint $table) {
            $table->id(); $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('quantity'); $table->string('purpose', 500);
            $table->date('loan_date'); $table->date('due_date'); $table->timestamp('returned_at')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan'])->default('menunggu');
            $table->text('note')->nullable(); $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans'); Schema::dropIfExists('asset_transactions');
        Schema::dropIfExists('assets'); Schema::dropIfExists('locations'); Schema::dropIfExists('categories');
    }
};
