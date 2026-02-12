<x-app-layout>
    <!-- @if(session('info'))
    <script>
        alert("{{ session('info') }}");
    </script>
    @endif -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
            {{ __('Friend Requests') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-lg p-6 border border-gray-100">

                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6 px-2">Pending Requests</h3>

                @forelse($requests as $request)
                <div class="flex items-center justify-between p-4 mb-4 bg-gray-50 rounded-xl border border-transparent hover:border-indigo-100 transition shadow-sm">
                    <div class="flex items-center">
                        <img class="h-12 w-12 rounded-full object-cover border-2 border-white shadow-sm"
                            src="{{ $request->user->profile_photo_url }}"
                            alt="{{ $request->user->name }}">

                        <div class="ml-4">
                            <div class="text-sm font-bold text-gray-900 uppercase">{{ $request->user->name }}</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase">Sent {{ $request->created_at->diffForHumans() }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('connect.accept', $request->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-[10px] font-black uppercase hover:bg-indigo-700 transition shadow-sm">
                                Accept
                            </button>
                        </form>

                        <form action="{{ route('connect.reject', $request->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-white text-red-600 border border-red-100 px-4 py-2 rounded text-[10px] font-black uppercase hover:bg-red-50 transition">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <p class="text-gray-400 font-bold uppercase text-xs tracking-widest">No new requests at the moment</p>
                </div>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>