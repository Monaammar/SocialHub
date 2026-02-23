<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase">
            {{ $user->name }}'s Profile
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-lg profile-header-card mb-8 border border-gray-100 overflow-hidden">
                <div class="p-8 flex flex-col items-center">
                    <img src="{{ $user->profile_photo_url }}"
                        alt="{{ $user->name }}"
                        class="h-16 w-16 rounded-full object-cover border-2 border-white shadow-md mb-4 mx-auto">
                    <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">{{ $user->name }}</h1>

                    @if($user->bio)
                    <p class="text-gray-600 text-center max-w-md mt-2 italic text-sm">"{{ $user->bio }}"</p>
                    @endif

                    <p class="text-gray-400 text-[10px] mt-2 font-bold uppercase tracking-widest">{{ $user->email }}</p>

                    <div class="profile-actions-wrapper mt-6">
                        @if(auth()->id() !== $user->id)
                        @php
                        $connection = \App\Models\Connection::where(function($q) use ($user) {
                        $q->where('user_id', auth()->id())->where('friend_id', $user->id);
                        })->orWhere(function($q) use ($user) {
                        $q->where('user_id', $user->id)->where('friend_id', auth()->id());
                        })->first();
                        @endphp

                        @if(!$connection)
                        <form action="{{ route('connect.send', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-post-square">
                                SEND CONNECTION REQUEST
                            </button>
                        </form>
                        @elseif($connection->status == 'pending')
                        <button class="btn-post-square bg-gray-400 cursor-not-allowed text-[10px]" disabled>
                            PENDING REQUEST
                        </button>
                        @elseif($connection->status == 'accepted')
                        <button class="btn-post-square bg-green-600 cursor-not-allowed text-white text-[10px]" disabled>
                            FRIENDS
                        </button>
                        @endif
                        @else
                        <a href="/user/profile" class="btn-post-square bg-indigo-50 text-indigo-600 border border-indigo-200 shadow-none hover:bg-indigo-100 text-[10px]">
                            EDIT MY PROFILE
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Connections -->
                <div class="md:col-span-1">
                    <div class="bg-white p-5 rounded-lg shadow-md border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Connections</h3>
                            <span class="text-[10px] font-bold text-indigo-500">{{ count($user->friends()) }}</span>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            @forelse($user->friends() as $friend)
                            <a href="{{ route('user.public.profile', $friend->id) }}" class="transition transform hover:scale-110" title="{{ $friend->name }}">
                                <img src="{{ $friend->profile_photo_url }}" class="h-10 w-10 rounded-full border border-gray-100 shadow-sm object-cover">
                            </a>
                            @empty
                            <div class="col-span-3 py-2 text-center">
                                <p class="text-[9px] text-gray-300 font-bold uppercase">No friends</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3 space-y-6">
                    <div class="flex items-center justify-between px-2">
                        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Recent Posts</h3>
                        <span class="text-[10px] bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-bold">
                            {{ $posts->count() }}
                        </span>
                    </div>

                    @forelse($posts as $post)
                    <div class="bg-white shadow-md rounded-lg p-6 border border-gray-100 relative">
                        @if(auth()->id() === $user->id)
                        <div class="absolute top-4 right-4 flex gap-2">
                            <a href="#" class="text-[9px] font-black text-indigo-400 hover:underline uppercase tracking-tighter">Edit</a>
                            <button class="text-[9px] font-black text-red-300 hover:underline uppercase tracking-tighter">Delete</button>
                        </div>
                        @endif

                        <div class="text-[9px] font-bold text-gray-400 mb-3 uppercase tracking-tight">
                            {{ $post->created_at->diffForHumans() }}
                        </div>

                        <p class="text-gray-800 leading-relaxed font-medium text-sm mb-4">{{ $post->content }}</p>

                        @if($post->image)
                        <div class="mt-4 rounded-lg overflow-hidden border border-gray-50 bg-gray-50 flex justify-center">
                            <img src="{{ asset('storage/' . $post->image) }}" class="max-h-64 object-contain">
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="bg-white p-12 text-center rounded-lg border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">No activities yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>