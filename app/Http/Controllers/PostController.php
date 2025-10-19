<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostCreateRequest;
use App\Http\Requests\PostUpdateRequest;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stringable;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $query = Post::with(['user', 'media'])->where('published_at', '<=', now())->withCount('claps')->latest();

        if ($user) {
            $ids =  $user->following()->pluck('user_id');
            $query->whereIn('user_id', $ids);
        }

        $posts = $query->simplePaginate(5);

        // dd($posts);

        return view('post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();

        return view('post.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostCreateRequest $request)
    {
        $validatedData = $request->validated();

        // dd($validatedData);

        // $image = $validatedData['image'];

        $validatedData['user_id'] = auth()->user()->id;  // auth()->id()



        // $imagePath =   $image->store('posts', 'public');
        // $validatedData['image'] = $imagePath;


        $post = Post::create($validatedData);

        $post->addMediaFromRequest('image')->toMediaCollection();

        return redirect()->route('dashboard');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $username, Post $post)
    {
        return view('post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::get();

        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        return view('post.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostUpdateRequest $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validated();
        $post->update($data);

        if ($data['image'] ?? false) {
            $post->addMediaFromRequest('image')
                ->toMediaCollection();
        }

        return redirect()->route('myPosts');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('dashboard');
    }

    public function category(Category $category)
    {
        $user = Auth::user();
        $query = $category->posts()->with(['user', 'media'])->where('published_at', '<=', now())->withCount('claps');


        if ($user) {
            $ids = Auth::user()->following()->pluck('user_id');
            $query->whereIn('user_id', $ids);
        }

        $posts = $query->latest()->simplePaginate(5);

        return view('post.index', compact('posts'));
    }

    public function myPosts()
    {

        $user = Auth::user();
        $posts = $user->posts()->with(['user', 'media'])->withCount('claps')->latest()->simplePaginate(5);

        return view('post.index', compact('posts'));
    }
}
