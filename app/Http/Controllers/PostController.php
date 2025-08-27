<?php

namespace App\Http\Controllers;
use App\Models\Post; // Ensure you import the Post model
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        // Sirf authenticated users ko CRUD allow
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index()
    {
        // Latest posts ko fetch karein aur paginate karein
        $posts = Post::latest()->paginate(5);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $request->user()->posts()->create($request->only('title', 'content'));
        return redirect()->route('posts.index')->with('success', 'Post created!');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post->update($request->only('title', 'content'));
        return redirect()->route('posts.index')->with('success', 'Post updated!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted!');
    }
}



// <x-app-layout>
//     <h1 class="text-2xl font-bold">All Posts</h1>

//     @auth
//         <a href="{{ route('posts.create') }}" class="text-blue-500 my-2 inline-block">+ New Post</a>
//     @endauth

//     @if(session('success'))
//         <p class="text-green-500">{{ session('success') }}</p>
//     @endif

//     @foreach ($posts as $post)
//         <div class="border p-4 my-2 rounded">
//             <h2 class="text-xl font-semibold">
//                 <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
//             </h2>
//             <p>{{ Str::limit($post->content, 100) }}</p>
//             <small>By {{ $post->user->name }}</small>

//             @can('update', $post)
//                 <a href="{{ route('posts.edit', $post) }}" class="text-green-500 ml-2">Edit</a>
//             @endcan

//             @can('delete', $post)
//                 <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
//                     @csrf
//                     @method('DELETE')
//                     <button class="text-red-500 ml-2">Delete</button>
//                 </form>
//             @endcan
//         </div>
//     @endforeach

//     {{ $posts->links() }}
// </x-app-layout>






