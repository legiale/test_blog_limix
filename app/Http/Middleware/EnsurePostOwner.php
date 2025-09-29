<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePostOwner
{
    /**
     * Handle an incoming request.
     *
     * This middleware expects route model binding using {post} so it will
     * read $request->route('post') (which is the Post model instance).
     *
     * For this prototype we accept a simulated current user id from:
     * - header 'X-USER-ID', or
     * - query param 'user_id'.
     */
    public function handle(Request $request, Closure $next)
    {
        $post = $request->route('post');

        if (!$post) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        $currentUserId = $request->header('X-USER-ID') ?? $request->query('user_id');

        if (!$currentUserId || (int) $post->user_id !== (int) $currentUserId) {
            return response()->json(['message' => 'Forbidden: you are not the author of this post.'], 403);
        }

        return $next($request);
    }
}
