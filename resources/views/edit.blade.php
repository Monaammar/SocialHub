<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Edit Your Post</h3>

                <form action="{{ route('posts.forceUpdate', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- شيلنا سطر @method('PUT') لأنه هو اللي كان معطل الدنيا عندك --}}

                    <textarea name="content" rows="4" class="w-full border-gray-300 rounded-md shadow-sm">{{ $post->content }}</textarea>

                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md mt-4">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>