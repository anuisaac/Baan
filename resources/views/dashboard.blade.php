<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-violet-50 min-h-screen">

        <div class="max-w-7xl mx-auto px-6">

            <!-- Heading -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-purple-900">
                    My Posts
                </h2>

                <p class="text-purple-400 mt-2">
                    Manage your posts in one place.
                </p>
            </div>

            <!-- Create Post Button -->
            <div class="mb-6">
                <a href="{{ route('posts.create') }}"
                class="bg-purple-600 text-white px-5 py-2
                        rounded-lg hover:bg-purple-700">
                    + Create New Post
                </a>
            </div>

            <!-- Posts -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($posts as $post)

                    <div class="bg-white rounded-xl shadow-sm
                                border border-purple-100 p-6">

                        <h3 class="text-xl font-semibold text-purple-900">
                            {{ $post->title }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-3">
                            {{ Str::limit($post->content, 120) }}
                        </p>

                        <p class="text-xs text-purple-400 mt-4">
                            Created: {{ $post->created_at->format('d M Y') }}
                        </p>

                        <!-- Actions -->
                        <div class="flex gap-3 mt-5">

                            <a href="{{ route('posts.edit', $post) }}"
                            class="text-purple-600 hover:text-purple-800
                                    text-sm font-medium">
                                Edit
                            </a>

                            <form action="{{ route('posts.delete', $post) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this post?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="text-red-500 hover:text-red-700
                                        text-sm font-medium">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full bg-white rounded-xl p-10
                                text-center border border-purple-100">

                        <p class="text-purple-800 font-semibold">
                            No posts yet!
                        </p>

                        <p class="text-purple-400 text-sm mt-2">
                            Create your first post to get started.
                        </p>

                    </div>

                @endforelse

            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $posts->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
