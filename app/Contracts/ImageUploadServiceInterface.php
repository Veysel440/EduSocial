<?php

namespace App\Contracts;


use App\Models\User;

interface ImageUploadServiceInterface
{
    public function uploadProfilePicture($file);
}
