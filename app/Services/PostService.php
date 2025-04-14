<?php

namespace App\Services;


use App\Contracts\PostServiceInterface;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostService implements PostServiceInterface
{
    public function getAll()
    {
        return Post::all();
    }

    public function find($id)
    {
        return Post::findOrFail($id);
    }

    public function store($request)
    {
        $data = [
            'user_id' => auth()->id(),
            'content' => $request->content,
        ];

        if ($request->hasFile('media_path')) {
            $data['media_path'] = $request->file('media_path')->store('posts', 'public');
        }

        Post::create($data);
    }

    public function update($request, $id)
    {
        $post = $this->find($id);
        $post->content = $request->content;

        if ($request->hasFile('media')) {
            if ($post->media_path) {
                Storage::delete('public/' . $post->media_path);
            }
            $post->media_path = $request->file('media')->store('posts', 'public');
        }

        $post->save();
    }

    public function delete($id)
    {
        $post = $this->find($id);
        $post->delete();
    }
}
