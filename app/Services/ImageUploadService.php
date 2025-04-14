<?php

namespace App\Services;


use Illuminate\Http\UploadedFile;

class ImageUploadService
{
    public function uploadProfilePicture(?UploadedFile $file): string
    {
        if ($file) {
            $imageName = time().'.'.$file->extension();
            $file->move(public_path('profiles'), $imageName);
            return $imageName;
        }

        return 'default.jpg';
    }
}
