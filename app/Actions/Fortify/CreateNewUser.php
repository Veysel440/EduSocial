<?php

namespace App\Actions\Fortify;

use App\Enums\AudienceRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Kayıtta yalnız kitle rolü seçilir. Personel yetkisi (staff_role) bu yoldan atanamaz (K7);
     * eğitimci rolü yönetici doğrulayana kadar ayrıcalık vermez (M09).
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => $this->passwordRules(),
            'audience_role' => ['required', Rule::enum(AudienceRole::class)],
        ], attributes: [
            'name' => 'ad soyad',
            'email' => 'e-posta',
            'password' => 'parola',
            'audience_role' => 'rol',
        ])->validate();

        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $role = AudienceRole::from($data['audience_role']);
            $membership = $user->audienceRoles()->make(['role' => $role]);
            $membership->verified_at = $role->requiresVerification() ? null : now();
            $membership->save();

            return $user;
        });
    }
}
