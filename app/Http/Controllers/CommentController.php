<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401); // если не зареган - перенаправление на страницу входа
        abort_unless($post->allowsComments(), 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Введите текст комментария.',
            'body.string' => 'Комментарий должен быть текстом.',
            'body.max' => 'Комментарий не должен быть длиннее 2000 символов.',
        ]);

        $comment = $post->comments()->make($data);
        $comment->user()->associate($user);
        $comment->save();

        return redirect()->route('posts.single', ['slug' => $post->slug])
            ->withFragment('comments')
            ->with('comment_status', 'Комментарий опубликован.');
    }
}
