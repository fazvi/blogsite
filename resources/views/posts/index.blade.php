<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">

        {{-- Page Title --}}
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">📚 All Posts</h1>

        {{-- Flash Success --}}
        @if(session('success'))
            <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- New Post Button --}}
        @auth
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-600
                      hover:from-indigo-600 hover:to-blue-700 text-white dark:text-gray-100
                      px-4 py-2 rounded-lg shadow-md transition duration-200 ease-in-out">
                📝 New Post
            </a>
        @endauth

        {{-- Posts List --}}
        @forelse($posts as $post)
            <div class="border p-4 rounded-xl shadow hover:shadow-lg transition duration-300 bg-white dark:bg-gray-800">
                <h2 class="text-xl font-semibold hover:text-blue-500">
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                </h2>
                <p class="text-gray-700 dark:text-gray-300 mt-1">{{ Str::limit($post->content, 120) }}</p>
                <small class="text-gray-500 dark:text-gray-400">✍️ By {{ $post->user->name }} | {{ $post->created_at->diffForHumans() }}</small>

                <div class="mt-3 flex items-center justify-between">
                    <a href="{{ route('posts.show', $post) }}"
                       class="text-blue-500 dark:text-blue-400 hover:underline font-medium">
                        👉 Read More
                    </a>

                    <div>
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="text-green-500 dark:text-green-400 hover:underline ml-2">✏️ Edit</a>
                        @endcan
                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 dark:text-red-400 hover:underline ml-2" onclick="return confirm('Are you sure?')">🗑 Delete</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 dark:text-gray-400 mt-4">🚫 No posts yet. Be the first to create one!</p>
        @endforelse

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>





