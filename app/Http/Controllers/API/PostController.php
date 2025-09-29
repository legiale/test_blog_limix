<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Throwable;
use App\Traits\ApiResponse;

class PostController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/posts
     */
    public function index(): JsonResponse
    {
        try {
            $posts = Post::with('author')->get();
            return $this->successResponse($posts, 'Posts retrieved');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * POST /api/posts
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $post = Post::create([
                'title'     => $data['title'],
                'content'   => $data['content'],
                'author_id' => $data['authorId'], // đảm bảo DB column là author_id
            ]);

            return $this->successResponse($post, 'Post created', 201);
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * GET /api/posts/{id}
     */
    public function show(Post $post): JsonResponse
    {
        try {
            return $this->successResponse($post->load('author'), 'Post retrieved');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * PUT /api/posts/{id}
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        try {
            $post->update($request->validated());
            return $this->successResponse($post, 'Post updated');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * DELETE /api/posts/{id}
     */
    public function destroy(Post $post): JsonResponse
    {
        try {
            $post->delete();
            return $this->successResponse(null, 'Post deleted', 204);
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }
}
