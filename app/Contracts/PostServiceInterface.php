<?php

namespace App\Contracts;


interface PostServiceInterface
{
    public function getAll();
    public function find($id);
    public function store($request);
    public function update($request, $id);
    public function delete($id);
}
