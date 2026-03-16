<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $validate = $request->validate([
            'title' => 'required',
            'body'=>'required'
        ]);

        Post::create($validate);
        return redirect()->route('posts.index')->with('sucess','posts created sucessfully');


    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $posts = Post::findOrFail($id);
        return view('posts.edit', compact('posts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
         $validate = $request->validate([
            'title' => 'required',
            'body'=>'required'
        ]);

        $post = Post::findOrFail($id);
        $post->update($validate);

        return redirect()->route('posts.index')->with('success','Post Updated Sucessfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        
        $post = Post::findOrFail($id);
        $post->delete();

        

        return redirect()->route('posts.index')->with('sucess', 'post deleted sucessfully');
    }
}
