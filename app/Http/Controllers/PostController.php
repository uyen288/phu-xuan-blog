<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

use App\Models\Post;
use Ramsey\Uuid\Type\Integer;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::select("id","title","user_id","category_id","created_at","status")
        ->with([
            "user:id,name",
            "category:id,name",
            "tags:id,name",
        ])
        ->withCount("comments")
        ->where("status", "published")
        ->latest()
        ->paginate(10);
        
        return view('posts.index', compact('posts'));
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated() + ['user_id' => 1]);
        return redirect()
            ->route('posts.index', $post)
            ->with('success', 'Tạo bài viết thành công!');
    }

    public function create()
    {
        return view('posts.create');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());
        return redirect()->route('posts.index', $post)->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Đã xóa bài viết');
    }

    public function trashed()
    {
        $posts = Post::onlyTrashed()->latest('deleted_at')->paginate(10);
        return view('posts.trashed', compact('posts'));
    }
    public function restore($id)
    {
        Post::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('posts.trashed')
            ->with('success', 'Đã khôi phục bài viết.');
    }
}
