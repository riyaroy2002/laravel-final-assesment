<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Category
            </h2>

            <a href="{{ route('categories.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    {{-- Category Name --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Category Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full border-gray-300 rounded shadow-sm focus:ring focus:ring-blue-200">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Slug --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Slug
                        </label>

                        <input type="text"
                               name="slug"
                               value="{{ old('slug') }}"
                               class="w-full border-gray-300 rounded shadow-sm focus:ring focus:ring-blue-200">

                        @error('slug')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Submit Button --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Save Category
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
<script>
    document.querySelector('input[name="name"]').addEventListener('keyup', function() {
        let slug = this.value
            .toLowerCase()
            .replace(/ /g, '-')
            .replace(/[^\w-]+/g, '');

        document.querySelector('input[name="slug"]').value = slug;
    });
</script>
