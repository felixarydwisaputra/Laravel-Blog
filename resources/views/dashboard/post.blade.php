<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Preview Post') }}
        </h2>

    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto py-2 sm:px-6 lg:px-8">
            <section class=" dark:bg-gray-900">
                <div class="max-w-screen-xl px-4 mx-auto  lg:px-6">
                    <figure class=" mx-auto">
                        <p class="text-5xl font-bold ">{{ $post->title }}</p>
                        <figcaption class="flex items-center  py-8 space-x-3">
                            <img class="w-10 h-10 rounded-full"
                                src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/profil.jpg') }}"
                                alt="{{ Auth::user()->name }}">
                            <div class="flex items-center">
                                <div class="pr-3 font-medium text-gray-900 dark:text-white">{{ $post->author->name }}
                                </div> |
                                <div class="pl-3 text-sm font-light text-gray-500 dark:text-gray-400">
                                    in {{ $post->category->name }}
                                </div>
                                <div
                                    class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                                    <a href="/dashboard/{{ $post->slug }}/edit"
                                        class="ml-4 flex bg-amber-500 items-center justify-center text-white hover:shadow-md hover:cursor-pointer bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                        <i class="ri-pencil-fill mr-2"></i>
                                        Edit post
                                    </a>
                                </div>
                                <div class="py-1">
                                    <button data-modal-target="popup-modal-{{ $post->id }}"
                                        data-modal-toggle="popup-modal-{{ $post->id }}"
                                        class="ml-2 flex bg-red-500 items-center justify-center text-white hover:shadow-md hover:cursor-pointer bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                        <i class="ri-delete-bin-line mr-1"></i>
                                        Delete</button>
                                </div>
                            </div>
                        </figcaption>
                        <p>
                            {!! $post->body !!} </p>
                        </p>
                        <div class="my-10">
                            <a href="/dashboard" class="text-sm text-blue-500">&laquo; Back to all posts.</a>
                        </div>
                    </figure>

                </div>
            </section>
            <div id="popup-modal-{{ $post->id }}" tabindex="-1"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg px-4 py-4 shadow-sm dark:bg-gray-700">
                        <button type="button"
                            class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-hide="popup-modal-{{ $post->id }}">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close
                                modal</span>
                        </button>
                        <div class="p-2 md:p-5 text-center">
                            <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                Are you sure you want to delete this
                                post?</h3>
                            <div class="flex justify-center">
                                <form action="/dashboard/{{ $post->slug }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button data-modal-hide="popup-modal-{{ $post->id }}" type="submit"
                                        class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                        Yes, I'm sure
                                    </button>
                                </form>
                                <button data-modal-hide="popup-modal-{{ $post->id }}" type="button"
                                    class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">No,
                                    cancel</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
