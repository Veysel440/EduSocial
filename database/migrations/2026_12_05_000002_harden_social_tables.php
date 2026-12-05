<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Veri bütünlüğü ve akış sorguları:
 *  - beğeni ve yer imlerinde (user_id, post_id) tekil kısıt (yarış koşulunda çift kayıt olmaz)
 *  - yer iminde anlamsız `content` / `media_path` kolonları kalkar
 *  - gönderiye tür (not, soru, duyuru) ve cursor pagination için kararlı indeksler
 *  - Laravel'in beklediği `password_reset_tokens` tablosu (eski `password_resets` hiç kullanılmıyordu)
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['likes', 'bookmarks'] as $table) {
            // Tekil kısıttan önce olası mükerrer satırları temizle; en eski kayıt kalır.
            $keep = DB::table($table)->selectRaw('MIN(id) as id')->groupBy('user_id', 'post_id')->pluck('id');
            DB::table($table)->whereNotIn('id', $keep)->delete();

            Schema::table($table, function (Blueprint $t) {
                $t->unique(['user_id', 'post_id']);
            });
        }

        Schema::table('bookmarks', function (Blueprint $t) {
            $t->dropColumn(['content', 'media_path']);
        });

        Schema::table('posts', function (Blueprint $t) {
            $t->string('type', 20)->default('note')->after('user_id');
            $t->index(['created_at', 'id']);
            $t->index(['user_id', 'created_at', 'id']);
        });

        Schema::table('comments', function (Blueprint $t) {
            $t->index(['post_id', 'created_at', 'id']);
        });

        Schema::table('messages', function (Blueprint $t) {
            $t->index(['sender_id', 'receiver_id', 'created_at']);
            $t->index(['receiver_id', 'read_status']);
        });

        Schema::dropIfExists('password_resets');
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::create('password_resets', function (Blueprint $t) {
            $t->string('email')->index();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::table('messages', function (Blueprint $t) {
            $t->dropIndex(['sender_id', 'receiver_id', 'created_at']);
            $t->dropIndex(['receiver_id', 'read_status']);
        });
        Schema::table('comments', fn (Blueprint $t) => $t->dropIndex(['post_id', 'created_at', 'id']));
        Schema::table('posts', function (Blueprint $t) {
            $t->dropIndex(['created_at', 'id']);
            $t->dropIndex(['user_id', 'created_at', 'id']);
            $t->dropColumn('type');
        });
        Schema::table('bookmarks', function (Blueprint $t) {
            $t->text('content')->nullable();
            $t->string('media_path')->nullable();
        });
        foreach (['likes', 'bookmarks'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropUnique(['user_id', 'post_id']));
        }
    }
};
