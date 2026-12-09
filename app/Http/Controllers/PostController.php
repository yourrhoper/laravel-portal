<?php

namespace App\Http\Controllers;

use App\Models\Post;

// публичная часть сайта (не путать с Admin\PostController)
class PostController extends Controller
{
    // главная страница: список постов
    public function index()
    {
        $posts = Post::with('category')->orderBy('id', 'desc')->paginate(2);

        return view('posts.index', compact('posts'));
    }

    // страница одного поста
    public function show($slug)
    {
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();
        $post->views += 1;
        $post->update();

        $comments = $post->allowsComments()
            ? $post->comments()->with('user:id,name')->latest('id')->paginate(20, pageName: 'comments_page')->fragment('comments')
            : null;

        return view('posts.show', compact('post', 'comments'));
    }
}
