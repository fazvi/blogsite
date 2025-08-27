
<x-app-layout>
    <h1 class="text-2xl">New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" class="mt-4">
        @csrf
        <input type="text" name="title" placeholder="Title" value="{{ old('title') }}" class="border p-2 w-full mb-2">
        <textarea name="content" placeholder="Content" class="border p-2 w-full mb-2">{{ old('content') }}</textarea>
        @error('title')<p class="text-red-500">{{ $message }}</p>@enderror
        @error('content')<p class="text-red-500">{{ $message }}</p>@enderror
        <button class="bg-blue-500 text-white px-4 py-2 mt-2">Save</button>
    </form>
</x-app-layout>
