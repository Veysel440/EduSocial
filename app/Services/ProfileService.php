<?php

namespace App\Services;


use App\Contracts\ProfileServiceInterface;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class ProfileService implements ProfileServiceInterface
{
    public function update(User $user, array $data): void
    {
        if (isset($data['profile_picture']) && $data['profile_picture'] instanceof UploadedFile) {
            $data['profile_picture'] = $this->uploadProfilePicture($data['profile_picture']);
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'about' => $data['about'] ?? null,
            'class_or_department' => $data['class_or_department'] ?? null,
            'profile_picture' => $data['profile_picture'] ?? $user->profile_picture,
        ]);
    }

    private function uploadProfilePicture(UploadedFile $file): string
    {
        return $file->store('profile_pictures', 'public');
    }
}
