<?php

use App\Support\LegacyNotificationImporter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Elle yazılmış `notifications` tablosundan Laravel Notifications şemasına geçiş (M19–M20).
 * Canlı veri olmadığı için expand–migrate–contract yerine tek adımlı, idempotent bir kopya yeterli.
 * Eski tablo önce `legacy_notifications` adını alır, kayıtlar taşınır, sonra kaldırılır.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('notifications', 'legacy_notifications');

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id', 'read_at', 'created_at']);
        });

        app(LegacyNotificationImporter::class)->import('legacy_notifications');

        Schema::drop('legacy_notifications');
    }

    public function down(): void
    {
        Schema::drop('notifications');
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('notification_text');
            $table->string('type')->default('post');
            $table->boolean('read_status')->default(false);
            $table->timestamps();
        });
    }
};
