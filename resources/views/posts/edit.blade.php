<x-app-layout>
    <h1 class="text-2xl">Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST" class="mt-4">
        @csrf @method('PUT')
        <input type="text" name="title" value="{{ old('title', $post->title) }}" class="border p-2 w-full mb-2">
        <textarea name="content" class="border p-2 w-full mb-2">{{ old('content', $post->content) }}</textarea>
        @error('title')<p class="text-red-500">{{ $message }}</p>@enderror
        @error('content')<p class="text-red-500">{{ $message }}</p>@enderror
        <button class="bg-green-500 text-white px-4 py-2 mt-2">Update</button>
    </form>
</x-app-layout>
