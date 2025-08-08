<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator ;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id(); 

        $posts = Post::where('user_id', '!=', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->through(function ($post) {
                return [
                    'title' => $post->title,
                    'description' => Str::limit($post->description, 512),
                ];
            });

    return response()->json($posts, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = Post::create([
            "title" => $request->title,
            "description" => $request->description,
            "contact_number" => $request->contact_number,
            "user_id" => auth()->id()
        ]);

        return response()->json([
            'status'=> 'success',
            'message' => 'Post created successfully!',
            'post' => $post,
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return response()->json([
            'post' => $post,
        ],201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        if (auth()->id() !== $post->user_id && auth()->user()->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to update this post.'
            ], 403);
        }
       
        $post->update([
            "title" => $request->title,
            "description" => $request->description,
            "contact_number" => $request->contact_number,
            "user_id" => auth()->id()
        ]);
        return response()->json([
            'status'=> 'success',
            'message' => 'Post updated successfully!',
            'post' => $post,
        ],201);  
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if (auth()->id() !== $post->user_id && auth()->user()->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to delete this post.'
            ], 403);
        }

        $post->delete();
        return  response()->json([
                'status'=> 'success',
                "message" => "post deleted successfully !"]);
    }
}
