<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Post
            </h2>

            <a href="{{ route('posts.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('posts.update',$post->id) }}" enctype="multipart/form-data">
                    @csrf


                    {{-- Category --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Category
                        </label>

                        <select name="category_id"
                                class="w-full border-gray-300 rounded shadow-sm">

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Title
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title',$post->title) }}"
                               class="w-full border-gray-300 rounded shadow-sm">

                        @error('title')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Slug --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Slug
                        </label>

                        <input type="text"
                               name="slug"
                               value="{{ old('slug',$post->slug) }}"
                               class="w-full border-gray-300 rounded shadow-sm">

                        @error('slug')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Content --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Content
                        </label>

                        <textarea name="text_content"
                                  rows="5"
                                  class="w-full border-gray-300 rounded shadow-sm">{{ old('text_content',$post->text_content) }}</textarea>

                        @error('text_content')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Old Image --}}
                    @if($post->image)
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">
                                Current Image
                            </label>

                            <img src="{{ asset($post->image_url) }}"
                                 class="w-32 rounded shadow">
                        </div>
                    @endif


                    {{-- Image Upload --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Change Image
                        </label>

                        <input type="file"
                               name="image"
                               class="w-full border-gray-300 rounded shadow-sm">

                        @error('image')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Submit --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Update Post
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>


<script>
    document.querySelector('input[name="title"]').addEventListener('keyup', function() {

        let slug = this.value
            .toLowerCase()
            .replace(/ /g, '-')
            .replace(/[^\w-]+/g, '');

        document.querySelector('input[name="slug"]').value = slug;
    });
</script>
