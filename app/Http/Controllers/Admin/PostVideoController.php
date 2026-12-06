<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostVideoController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/webm|max:51200',
        ]);

        $path = $request->file('video')->store('posts/content');
        abort_if($path === false, 500);

        return response()->json(['url' => asset('uploads/'.$path)]);
    }
}
