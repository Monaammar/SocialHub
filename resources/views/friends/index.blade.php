<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Friends List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                @if($friends->isEmpty())
                <p class="text-gray-500 text-center">You don't have any friends in your list yet.</p>
                @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($friends as $friend)
                    <div class="flex items-center p-4 border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition">
                        <img class="h-14 w-14 rounded-full object-cover border-2 border-indigo-500" src="{{ $friend->profile_photo_url }}" alt="{{ $friend->name }}">

                        <div class="ml-4">
                            <div class="text-lg font-semibold text-gray-900">{{ $friend->name }}</div>
                            <div class="text-sm text-gray-500">{{ $friend->email }}</div>
                        </div>

                        <div class="ml-auto">
                            <a href="{{ route('user.public.profile', $friend->id) }}" class="inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold hover:bg-indigo-200">
                                View Profile
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>