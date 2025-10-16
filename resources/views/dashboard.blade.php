<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- toast --}}
    @if (Session::has('success'))
        <div class="flex justify-center">
            <div id="toast-success"
                class="absolute bottom-0 right-5 flex items-center w-full max-w-sm p-4 mb-4 text-gray-500 bg-white rounded-lg shadow-sm dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                    </svg>
                    <span class="sr-only">Check icon</span>
                </div>
                <div class="ms-3 text-sm font-normal">{{ Session::get('success') }}</div>
                <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-success" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        </div>
    @endif


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden sm:rounded-lg">
                <div class="text-gray-900">
                    <section class=" dark:bg-gray-900 p-3 sm:p-5 ">
                        <div class="mx-auto max-w-screen-xl px-4">
                            <!-- Start coding here -->
                            <div class="shadow-md border relative bg-white sm:rounded-lg p-10">
                                <div
                                    class="flex flex-col md:flex-row items-center justify-start space-y-3 md:space-y-0 md:space-x-4 py-4">
                                    <div class="w-full md:w-1/2 ">
                                        <form class="flex items-center" method="GET" action="/dashboard">
                                            <label for="simple-search" class="sr-only">Search</label>
                                            <div class="relative w-full ">
                                                <div
                                                    class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                    <svg aria-hidden="true"
                                                        class="w-5 h-5 text-gray-500 dark:text-gray-400"
                                                        fill="currentColor" viewbox="0 0 20 20"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd"
                                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <input type="text" id="keyword" name="keyword"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                    placeholder="Search by title...">
                                            </div>
                                        </form>
                                    </div>
                                    <div
                                        class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                                        <a href="/dashboard/create"
                                            class="flex bg-blue-500 items-center justify-center text-white hover:shadow-md hover:cursor-pointer bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path clip-rule="evenodd" fill-rule="evenodd"
                                                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                                            </svg>
                                            Add new post
                                        </a>
                                    </div>
                                </div>
                                <div class="overflow-x-auto">
                                    @if ($posts->isEmpty())
                                        <div class="p-10 text-center text-gray-500">Belum ditemukan post.</div>
                                    @else
                                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 z-50">
                                            <thead
                                                class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                                <tr>

                                                    <th scope="col" class="px-4 py-3">#</th>
                                                    <th scope="col" class="px-4 py-3">Title</th>
                                                    <th scope="col" class="px-4 py-3">Author</th>
                                                    <th scope="col" class="px-4 py-3">Category</th>
                                                    <th scope="col" class="px-4 py-3">Posted At</th>
                                                    <th scope="col" class="px-4 py-3">
                                                        <span class="sr-only">Actions</span>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($posts as $post)
                                                    <tr
                                                        class="border-b dark:border-gray-700 hover:bg-gray-50 hover:cursor-pointer">
                                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>

                                                        <th scope="row"
                                                            class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                            <a
                                                                href="/dashboard/{{ $post->slug }}">{{ $post->title }}</a>
                                                        </th>
                                                        <td class="px-4 py-3">{{ $post->author->name }}</td>
                                                        <td class="px-4 py-3">{{ $post->category->name }}</td>
                                                        <td class="px-4 py-3">
                                                            {{ $post->created_at->diffForHumans() }}
                                                        </td>
                                                        <td class="px-4 py-3 flex items-center justify-end">
                                                            <button id="apple-imac-27-dropdown-button"
                                                                data-dropdown-toggle="apple-{{ $post->id }}-imac-27-dropdown"
                                                                class="inline-flex items-center p-0.5 text-sm font-medium text-center text-gray-500 hover:cursor-pointer hover:text-gray-800 rounded-lg focus:outline-none dark:text-gray-400 dark:hover:text-gray-100"
                                                                type="button">
                                                                <svg class="w-5 h-5" aria-hidden="true"
                                                                    fill="currentColor" viewbox="0 0 20 20"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                                </svg>
                                                            </button>
                                                            <div id="apple-{{ $post->id }}-imac-27-dropdown"
                                                                class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                                                    aria-labelledby="apple-imac-27-dropdown-button">
                                                                    {{-- <li>
                                                                        <a href="/dashboard/{{ $post->slug }}"
                                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                                            <i class="ri-eye-fill mr-1"></i>
                                                                            Show</a>
                                                                    </li> --}}
                                                                    <li>
                                                                        <a href="/dashboard/{{ $post->slug }}/edit"
                                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                                            <i class="ri-pencil-fill mr-1"></i>
                                                                            Edit</a>
                                                                    </li>
                                                                </ul>
                                                                <div class="py-1">
                                                                    <button
                                                                        data-modal-target="popup-modal-{{ $post->id }}"
                                                                        data-modal-toggle="popup-modal-{{ $post->id }}"
                                                                        class="block w-full text-start py-2 px-4 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white text-red-600">
                                                                        <i class="ri-delete-bin-line mr-1"></i>
                                                                        Delete</button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <div id="popup-modal-{{ $post->id }}" tabindex="-1"
                                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                                        <div class="relative p-4 w-full max-w-md max-h-full">
                                                            <div
                                                                class="relative bg-white rounded-lg px-8 py-4 shadow-sm dark:bg-gray-700">
                                                                <button type="button"
                                                                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                                                    data-modal-hide="popup-modal-{{ $post->id }}">
                                                                    <svg class="w-3 h-3" aria-hidden="true"
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none" viewBox="0 0 14 14">
                                                                        <path stroke="currentColor"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                                    </svg>
                                                                    <span class="sr-only">Close
                                                                        modal</span>
                                                                </button>
                                                                <div class="p-4 md:p-5 text-center">
                                                                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200"
                                                                        aria-hidden="true"
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none" viewBox="0 0 20 20">
                                                                        <path stroke="currentColor"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                    </svg>
                                                                    <h3
                                                                        class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                                                        Are you sure you want to delete this
                                                                        post?</h3>
                                                                    <form action="/dashboard/{{ $post->slug }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button
                                                                            data-modal-hide="popup-modal-{{ $post->id }}"
                                                                            type="submit"
                                                                            class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                                                            Yes, I'm sure
                                                                        </button>
                                                                    </form>
                                                                    <button
                                                                        data-modal-hide="popup-modal-{{ $post->id }}"
                                                                        type="button"
                                                                        class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">No,
                                                                        cancel</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </tbody>
                                        </table>
                                        <div class="p-4">
                                            {{ $posts->links() }}
                                        </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
