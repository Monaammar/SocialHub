<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Search Results') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6 border border-gray-100 flex justify-between items-center">
                <span class="text-sm font-bold text-gray-500 uppercase tracking-widest">
                    Found ({{ $users->count() }}) result(s) for "{{ $query }}"
                </span>
                <a href="{{ route('dashboard') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                    Back to Feed
                </a>
            </div>

            <div class="space-y-4">
                @forelse($users as $user)
                    <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-gray-100 transition hover:shadow-2xl">
                        <div class="p-6 flex items-center justify-between">
                            
                            <div class="flex items-center">
                                <div class="relative">
                                    <img class="h-16 w-16 rounded-full object-cover border-2 border-indigo-50 shadow-sm" 
                                         src="{{ $user->profile_photo_url }}" 
                                         alt="{{ $user->name }}">
                                    <span class="absolute bottom-0 right-0 block h-4 w-4 rounded-full bg-green-400 border-2 border-white"></span>
                                </div>
                                
                                <div class="ml-4">
                                    <div class="text-lg font-black text-gray-900 uppercase tracking-tight">
                                        {{ $user->name }}
                                    </div>
                                    <div class="text-xs font-medium text-gray-400">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>

                            <div>
                                <a href="{{ route('profile.user.show', $user->id) }}" class="btn-post-square">
                                    VIEW PROFILE
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center border-2 border-dashed border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <h3 class="text-lg font-bold text-gray-900 uppercase">No users found</h3>
                        <p class="mt-1 text-sm text-gray-500">We couldn't find anyone matching your search criteria.</p>
                        <div class="mt-6">
                            <a href="{{ route('dashboard') }}" class="btn-post-square">
                                Try Again
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>