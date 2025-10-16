<x-app-layout>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    @endpush
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Post Page') }}
        </h2>

    </x-slot>


    <div class="py-6">
        <div class="max-w-7xl mx-auto ">
            <section class=" dark:bg-gray-900">
                <div class="py-2 px-20 mx-auto lg:py-8">
                    {{-- valdasi error --}}
                    <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Update a post</h2>
                    <form action="/dashboard/{{ $post->slug }}" method="POST" id="postForm">
                        @csrf
                        @method('PATCH')
                        <div class="mt-4">
                            <label for="name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title</label>
                            <input type="text" name="title" id="title"
                                class="@error('title')
                                    bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500  dark:text-red-500 dark:placeholder-red-500 dark:border-red-500
                                @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Type post title" autofocus value="{{ old('title') ?? $post->title }}">
                            @error('title')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mt-4">
                            <label for="category"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Category</label>
                            <select id="category" name="category"
                                class="@error('category')
                                    bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500  dark:text-red-500 dark:placeholder-red-500 dark:border-red-500
                                @enderror bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option selected="" value="">Select post category
                                </option>
                                @foreach (App\Models\Category::get() as $category)
                                    <option value="{{ $category->id }}" @selected((old('category') ?? $post->category->id) == $category->id)>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mt-4">
                            <label for="description"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                            <textarea id="body" rows="8" name="body"
                                class="@error('body')
                                    bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500  dark:text-red-500 dark:placeholder-red-500 dark:border-red-500
                                @enderror hidden block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Your body post here">{{ old('body') ?? $post->body }}</textarea>
                            <div id="editor" class=" bg-white rounded-b-lg">
                                {!! old('body') ?? $post->body !!}
                            </div>
                            @error('body')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2.5 hover:cursor-pointer shadow-md mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
                                <i class="ri-check-fill mr-2"></i>Edit post
                            </button>
                            <a href="/dashboard"
                                class="inline-flex items-center px-4 py-2.5 hover:cursor-pointer shadow-md mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-red-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
                                <i class="ri-close-large-line mr-2"></i></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
    @push('script')
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

        <!-- Initialize Quill editor -->
        <script>
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Write your body post here...'
            });


            const postForm = document.querySelector('#postForm');
            const postBody = document.querySelector('#body');
            const editorQuill = document.querySelector('#editor');

            postForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const content = editorQuill.children[0].innerHTML;

                postBody.value = content;

                this.submit();
            })
        </script>
    @endpush
</x-app-layout>
