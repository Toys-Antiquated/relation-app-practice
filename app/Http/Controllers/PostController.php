<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $tag = $request->input('tag');
        $query = Post::with('tags')->withCount('comments');

        if ($tag) {
            $query->whereRelation('tags', 'name', $tag);
        }

        $posts = $query->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::with(['tags', 'comments'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }
}
