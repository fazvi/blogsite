<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-6">

        {{-- Post Details --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $post->title }}</h1>
            <p class="mt-4 text-gray-700 dark:text-gray-300 leading-relaxed">{{ $post->content }}</p>
            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">✍️ By {{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}</p>
        </div>

        {{-- Back to All Posts --}}
        <div>
            <a href="{{ route('posts.index') }}"
               class="inline-block bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200
                      px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                ← Back to All Posts
            </a>
        </div>

        {{-- Comments Section --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 space-y-4">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">💬 Comments</h2>

            @forelse($post->comments as $comment)
                <div class="border border-gray-200 dark:border-gray-700 p-4 rounded-lg bg-gray-50 dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200">
                    <p class="text-gray-800 dark:text-gray-200">{{ $comment->content }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        By {{ $comment->user->name }} • {{ $comment->created_at->diffForHumans() }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500 dark:text-gray-400 mt-2">🚫 No comments yet. Be the first to comment!</p>
            @endforelse

            {{-- Add Comment Form --}}
            @auth
                <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-4 space-y-2">
                    @csrf
                    <textarea name="content" rows="4"
                              class="w-full border border-gray-300 dark:border-gray-700 rounded-lg p-3
                                     text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-900
                                     focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 transition"
                              placeholder="Write your comment..."></textarea>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700
                                   text-white px-5 py-2 rounded-lg shadow-md font-medium transition">
                        ➕ Add Comment
                    </button>
                </form>
            @else
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">🔐 Login to add a comment.</p>
            @endauth
        </div>

    </div>
</x-app-layout>
