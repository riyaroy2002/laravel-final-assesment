<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Categories
            </h2>

            @if(auth()->user()->hasRole('Admin'))
                <a href="{{ route('categories.create') }}"
                   class="inline-flex items-center px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition bg-dark">
                    + Add Category
                </a>
            @endif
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
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Slug</th>

                            @if(auth()->user()->hasRole('Admin'))
                                <th class="px-6 py-3 text-center">Action</th>
                            @endif
                        </tr>
                    </thead>


                    <tbody class="divide-y">

                        @forelse($categories as $category)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $category->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $category->slug }}
                                </td>


                                @if(auth()->user()->hasRole('Admin'))
                                <td class="px-6 py-4 text-center">

                                    <div class="flex justify-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('categories.edit',$category->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('categories.destroy',$category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this category?')">

                                            @csrf


                                            <button
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-6 text-gray-500">
                                    No Categories Found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="p-5">
                {{ $categories->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
