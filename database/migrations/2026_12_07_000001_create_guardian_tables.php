<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Veli–öğrenci bağı (M41–M46). İki anahtarlı: öğrencinin ürettiği tek kullanımlık kod (rıza) ve
 * okul yönetiminin onayı. Onaylanmamış bağ hiçbir yetki açmaz.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardian_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            // Kodun kendisi saklanmaz; uygulama anahtarıyla HMAC'i saklanır.
            $table->string('code_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->foreignId('used_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['student_id', 'used_at']);
        });

        Schema::create('guardian_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('relation', 24);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['guardian_id', 'student_id']);
            $table->index(['student_id', 'verified_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_links');
        Schema::dropIfExists('guardian_invites');
    }
};
