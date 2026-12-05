<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lansman engelleyici moderasyon katmanı (M21–M22): engelleme, şikâyet, otomatik gizleme,
 * hesap askıya alma ve değiştirilemez denetim kaydı.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blocker_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blocked_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['blocker_id', 'blocked_id']);
            $table->index('blocked_id');
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            // Şikâyet eden hesabını silse de kanıt ve karar kaydı kalır.
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject_type', 16);
            $table->unsignedBigInteger('subject_id');
            $table->foreignId('reported_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 32);
            $table->text('details')->nullable();
            $table->unsignedTinyInteger('priority')->default(0);
            $table->string('status', 16)->default('open');
            // İçerik silinse de moderatörün ve itirazın dayanağı olarak şikâyet anındaki metin.
            $table->text('snapshot')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamps();

            $table->unique(['reporter_id', 'subject_type', 'subject_id']);
            $table->index(['subject_type', 'subject_id', 'status']);
            $table->index(['status', 'priority', 'created_at']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64)->index();
            $table->string('subject_type', 16)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            // Kayıt, konu silindikten sonra da okunabilir kalmalı.
            $table->string('subject_label')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::table('posts', fn (Blueprint $t) => $t->timestamp('hidden_at')->nullable()->after('type'));
        Schema::table('comments', fn (Blueprint $t) => $t->timestamp('hidden_at')->nullable());
        Schema::table('users', function (Blueprint $t) {
            $t->timestamp('suspended_at')->nullable();
            $t->string('suspension_reason', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['suspended_at', 'suspension_reason']));
        Schema::table('comments', fn (Blueprint $t) => $t->dropColumn('hidden_at'));
        Schema::table('posts', fn (Blueprint $t) => $t->dropColumn('hidden_at'));
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('user_blocks');
    }
};
