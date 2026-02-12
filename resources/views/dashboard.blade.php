<x-app-layout>
    <div class="dashboard-container py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 mb-8">
            <div class="search-input-wrapper bg-white rounded-lg shadow p-2">
                <form action="{{ route('search') }}" method="GET" class="flex items-center">
                    <svg class="h-5 w-5 text-gray-400 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="query" value="{{ request('query') }}" placeholder="Search for friends..." class="w-full border-none focus:ring-0 text-sm">
                </form>
            </div>
        </div>

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-lg p-6 mb-8">
                <form action="/posts" method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="content" rows="3" class="w-full border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 resize-none mb-4 p-3" placeholder="What's on your mind?" required></textarea>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center">
                            <input type="file" name="image" id="post-image" class="hidden" accept="image/*">
                            <label for="post-image" class="cursor-pointer flex items-center gap-2 text-gray-500 hover:text-indigo-600 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm font-semibold">Add Photo</span>
                            </label>
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">
                            POST NOW
                        </button>
                    </div>
                </form>
            </div>

            @foreach($posts as $post)
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-100">
                <div class="flex items-center mb-4">
                    <img class="h-10 w-10 rounded-full object-cover border" src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}">
                    <div class="ml-4">
                        <div class="text-sm font-bold text-gray-900">{{ $post->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="text-gray-800 mb-4 leading-relaxed">
                    {{ $post->content }}
                </div>

                @if($post->image)
                <div class="mb-4 rounded-lg overflow-hidden border border-gray-100" style="max-width: 400px;">
                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover">
                </div>
                @endif

                <div class="flex items-center gap-4 border-t pt-2 mt-4">
                    <form action="{{ route('posts.like', $post) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ $post->likes()->where('user_id', auth()->id())->exists() ? 'text-red-600' : 'text-gray-400' }}" fill="{{ $post->likes()->where('user_id', auth()->id())->exists() ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </form>

                    <div class="relative group inline-block">
                        <span class="text-sm font-extrabold text-gray-700 cursor-pointer border-b border-dotted border-gray-400">
                            {{ $post->likes->count() }} Likes
                        </span>
                        
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover:block bg-gray-900 text-white text-xs rounded p-2 min-w-[120px] z-50 shadow-xl">
                            <p class="font-bold border-b border-gray-700 mb-1 pb-1 text-center text-indigo-400">Liked by:</p>
                            <ul class="max-h-32 overflow-y-auto">
                                @forelse($post->likes as $like)
                                    <li class="whitespace-nowrap py-0.5">• {{ $like->user->name }}</li>
                                @empty
                                    <li class="italic text-gray-400">No likes yet</li>
                                @endforelse
                            </ul>
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-8 border-transparent border-t-gray-900"></div>
                        </div>
                    </div>
                    </div>

                <div class="mt-4 bg-gray-50 p-4 rounded-lg">
                    @foreach($post->comments as $comment)
                    <div class="flex gap-2 mb-3">
                        <img class="h-8 w-8 rounded-full object-cover" src="{{ $comment->user->profile_photo_url }}">
                        <div class="bg-white p-2 rounded-lg shadow-sm flex-1">
                            <p class="text-xs font-bold text-indigo-600">{{ $comment->user->name }}</p>
                            <p class="text-sm text-gray-700">{{ $comment->body }}</p>
                        </div>
                    </div>
                    @endforeach

                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-3 flex gap-2">
                        @csrf
                        <input type="text" name="body" placeholder="Write a comment..." class="flex-1 border-gray-300 rounded-md text-sm focus:ring-indigo-500" required>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-1 rounded-md text-xs font-bold hover:bg-indigo-700">Reply</button>
                    </form>
                </div>

                @if(auth()->id() === $post->user_id)
                <div class="mt-3 text-xs flex gap-4 border-t pt-2 font-bold uppercase" wire:ignore>
                    <a href="{{ url('posts/'.$post->id.'/edit') }}" class="text-indigo-600 hover:underline">
                        Edit
                    </a>

                    <a href="{{ route('posts.forceDelete', $post->id) }}" 
                       onclick="return confirm('Are you sure you want to delete this post?')" 
                       class="text-red-600 hover:underline">
                        Delete
                    </a>
                </div>
                @endif
            </div>
            @endforeach

        </div>
    </div>
</x-app-layout>