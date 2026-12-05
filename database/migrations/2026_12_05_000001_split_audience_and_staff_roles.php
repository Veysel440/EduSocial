<?php

use App\Enums\AudienceRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tek değerli `users.user_type` enum'u yerine:
 *  - `audience_role_user`: kullanıcının bir veya daha çok kitle rolü (öğrenci, mezun, veli, eğitimci)
 *  - `users.staff_role`: personel yetkisi (none | moderator | admin), yalnız yönetici atar
 * Eski eğitimci kayıtları doğrulanmamış olarak taşınır: kayıt formundan gelen rol ayrıcalık vermez (K7, M09).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audience_role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'role']);
            $table->index('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_role', 20)->default('none')->after('password');
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable()->after('email');
        });

        $now = now();
        DB::table('users')->select(['id', 'user_type'])->orderBy('id')->each(function ($user) use ($now) {
            $role = AudienceRole::fromLegacy((string) $user->user_type);
            if ($role === null) {
                return;
            }
            DB::table('audience_role_user')->insertOrIgnore([
                'user_id' => $user->id,
                'role' => $role->value,
                'verified_at' => $role->requiresVerification() ? null : $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('user_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_type')->nullable();
        });

        DB::table('audience_role_user')->orderBy('id')->each(function ($row) {
            $legacy = array_search($row->role, ['öğrenci' => 'student', 'mezun' => 'graduate', 'veli' => 'parent', 'eğitimci' => 'educator'], true);
            DB::table('users')->where('id', $row->user_id)->whereNull('user_type')->update(['user_type' => $legacy ?: null]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['staff_role', 'remember_token', 'email_verified_at']);
        });
        Schema::dropIfExists('audience_role_user');
    }
};
