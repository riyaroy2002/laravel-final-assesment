<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Posts
            </h2>

            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition">
                + Add Post
            </a>
        </div>
    </x-slot>


    {{-- Body --}}
    <div class="py-10 px-6 lg:px-12">

        <div class="bg-white shadow-md rounded-xl overflow-hidden">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-5 py-3">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-100 text-gray-700 uppercase">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Image</th>
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3">Category</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>


                    <tbody class="divide-y">

                        @forelse($posts as $post)

                            <tr class="hover:bg-gray-50">

                                {{-- Serial --}}
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>


                                {{-- Image --}}
                                <td class="px-6 py-4">
                                    @if($post->image)
                                        <img src="{{ asset($post->image_url) }}"
                                             class="w-16 h-16 object-cover rounded">
                                    @else
                                        <span class="text-gray-400">No Image</span>
                                    @endif
                                </td>


                                {{-- Title --}}
                                <td class="px-6 py-4 font-medium">
                                    {{ $post->title }}
                                </td>


                                {{-- Category --}}
                                <td class="px-6 py-4">
                                    {{ $post->category->name ?? '-' }}
                                </td>


                                {{-- Status Badge --}}
                                <td class="px-6 py-4">

                                    @if($post->status == 'published')

                                        <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                                            Published
                                        </span>

                                    @else

                                        <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">
                                            Draft
                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td class="px-6 py-4 text-center">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('posts.edit',$post->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('posts.destroy',$post->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this post?')">

                                            @csrf


                                            <button
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">
                                    No Posts Found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="p-5">
                {{ $posts->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
