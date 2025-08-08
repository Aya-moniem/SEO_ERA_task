<?php

namespace App\Http\Controllers\AdminDashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy("created_at","desc")->paginate(10);
        return view("Dashboard.posts.index",compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $post = new Post();
        return view("Dashboard.posts.create",compact("post"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        Post::create([
            "title" => $request->title,
            "description" => $request->description,
            "contact_number" => $request->contact_number,
            "user_id" => auth()->id()
        ]);
        return redirect()->route("posts.index")->with("success", "post added successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("Dashboard.posts.show",compact("post"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view("Dashboard.posts.edit",compact("post"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->all());
        return redirect()->route("posts.index")->with("success", "post updated successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route("dashboard")->with("success", "post deleted successfully!");

    }
}
