<?php

namespace App\Contracts;

use Illuminate\Http\Request;
interface AdminCommentServiceInterface
{
    public function getAllComments();
    public function store(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findById(int $id);
}
