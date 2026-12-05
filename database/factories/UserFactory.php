<?php

namespace Database\Factories;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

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

    public function staff(StaffRole $role): static
    {
        return $this->afterCreating(function (User $user) use ($role) {
            $user->forceFill(['staff_role' => $role])->save();
        });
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
