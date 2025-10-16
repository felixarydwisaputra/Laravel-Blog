<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Post $posts)
    {
        $posts = $posts->where('author_id', '=', Auth::user()->id);

        if (request('keyword')) {
            $posts = $posts->where('title', 'like', '%'.request('keyword').'%');
        }

        return view('dashboard', ['posts' => $posts->latest()->paginate(5)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // validasi input
        $request->validate([
            'title' => 'required|unique:posts',
            'category' => 'required',
            'body' => 'required|min:20',
        ]);

        Post::create(
            [
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'author_id' => Auth::user()->id,
                'category_id' => $request->category,
                'body' => $request->body,
            ]);

        return redirect('/dashboard')->with(['success' => 'Post anda berhasil ditambahkan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('dashboard.post', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // validasi
        $request->validate([
            'title' => 'required|unique:posts,title'.$post->id,
            'category' => 'required',
            'body' => 'required|min:20',
        ]);
        // update
        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'author_id' => Auth::user()->id,
            'category_id' => $request->category,
            'body' => $request->body,
        ]);

        // redirect
        return redirect('/dashboard')->with(['success' => 'Post anda berhasil diubah!']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect('/dashboard')->with(['success' => 'Post anda berhasil dihapus!']);

    }
}
