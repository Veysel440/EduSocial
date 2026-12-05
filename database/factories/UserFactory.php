<?php

namespace Database\Factories;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake('tr_TR')->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'about' => null,
            'class_or_department' => null,
        ];
    }

    /** Kitle rolü varsayılan olarak yok; testler ihtiyaç duyduğu rolü açıkça ekler. */
    public function student(): static
    {
        return $this->role(AudienceRole::Student);
    }

    public function role(AudienceRole $role, bool $verified = true): static
    {
        return $this->afterCreating(fn (User $user) => $this->attachRole($user, $role, $verified));
    }

    /** Personel gerçekte 2FA'sız yetki kullanamaz (M47); bu yüzden durum varsayılan olarak onaylı 2FA ile gelir. */
    public function staff(StaffRole $role): static
    {
        return $this->afterCreating(function (User $user) use ($role) {
            $user->forceFill(['staff_role' => $role])->save();
        })->withTwoFactor();
    }

    public function withTwoFactor(): static
    {
        return $this->afterCreating(fn (User $user) => $user->forceFill([
            'two_factor_secret' => encrypt((new Google2FA)->generateSecretKey()),
            'two_factor_recovery_codes' => encrypt(json_encode(['KURTARMA-KODU-1', 'KURTARMA-KODU-2'])),
            'two_factor_confirmed_at' => now(),
        ])->save());
    }

    public function withoutTwoFactor(): static
    {
        return $this->afterCreating(fn (User $user) => $user->forceFill([
            'two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null,
        ])->save());
    }

    public function unverified(): static
    {
        return $this->state(['email_verified_at' => null]);
    }

    public function admin(): static
    {
        return $this->staff(StaffRole::Admin);
    }

    private function attachRole(User $user, AudienceRole $role, bool $verified): void
    {
        $m = $user->audienceRoles()->firstOrNew(['role' => $role->value]);
        $m->verified_at = $verified ? now() : null;
        $m->save();
        $user->unsetRelation('audienceRoles');
    }
}
