<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="flex">
            <!-- Download Button -->
            <div class="px-10">
                <form method="GET" action="{{ route('files.download_form', $file->id) }}">
                    @csrf
                    <x-primary-button class="mt-4">{{ __('Download the file') }}</x-primary-button>
                </form>
            </div>
            @if (Auth::user()->id == $file->creator->id)
            <!-- Edit Button -->
            <div class="px-10">
                <form method="GET" action="{{ route('files.edit', $file) }}">
                    @csrf
                    <x-primary-button class="mt-4">{{ __('Edit the file') }}</x-primary-button>
                </form>
            </div>
            <!-- Delete Button -->
            <div class="px-10">
                <form method="POST" action="{{ route('files.destroy', $file) }}">
                    @csrf
                    @method('delete')
                    <a :href="route('files.destroy', $file)" onclick="event.preventDefault(); this.closest('form').submit();">
                        <x-danger-button class="mt-4">{{ __('Delete the file') }}</x-danger-button>
                        <x-input-error :messages="$errors->get('file')" class="mt-2" />
                    </a>
                </form>
            </div>
            @endif
        </div>
        <div class="mt-6 bg-white shadow-sm rounded-lg divide-y">
            <div class="p-6 flex space-x-2">
                <div class="flex-1">
                    <div class="justify-between items-center">
                        <div>
                            <p class="text-gray-800 font-semibold">{{ $file->name }}</p>
                            <x-nav-link :href="route('user', $file->creator)" :active="request()->routeIs('user')">
                                <p class="ml-2 text-gray-800">{{ $file->creator->name }}</p>
                            </x-nav-link>
                            <div class="mt-6 bg-gray-100 shadow-sm rounded-lg">
                                <div class="p-6 space-x-2 ">
                                    <p class="text-gray-800 font-semibold">{{ $file->nb_download }}
                                        @if ($file->nb_download<2) {{ __(' download') }} @else {{ __(' downloads') }} @endif &middot; {{ $file->created_at->format('j M Y') }}</p>
                                            <p class="text-gray-800">{{ $file->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Comment section -->
        <div class="flex space-x-2">
            <div class="flex-1">
                <div class="justify-between items-center">
                    <div class="p-8">
                        @if ($error != "")
                        <p class="text-sm text-red-600 space-y-1">$error</p>
                        @else
                        <!-- Comment count-->
                        <div class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 ">
                            {{ __('Comments: ')}} {{ sizeof($comments) }}
                        </div>
                        <form class="flex" method="post" action="{{ route('files.comment', $file->id)}}" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="px-50 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                                <!-- Text -->
                                <textarea name="comment" placeholder="{{ __('Add a comment...') }}" class="block w-full border-gray-500 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-2 bg-gray-300">{{ old('comment') }}</textarea>
                                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                            </div>
                            <input type='hidden' , name="new_id" value="{{ $comments->max('id')+1 }}" />
                            <div class="p-8">
                                <!-- Publish button -->
                                <x-primary-button>{{ __('Publish') }}</x-primary-button>
                            </div>
                        </form>
                    </div>
                    <!-- Comment list -->
                    @foreach($comments as $comment)
                    <div class="px-5">
                        <div class="flex">
                            <div>
                                <div>
                                    <x-nav-link :href="route('user', $comment['user'])" :active="request()->routeIs('user')">
                                        {{ $comment['user']->name }}
                                    </x-nav-link>
                                    &middot; {{ $comment['date']}}
                                </div>
                                <div class="px-5">
                                    {{ $comment['text']}}
                                </div>
                            </div>
                            <div class="col">
                                <!-- Dropdown -->
                                <x-dropdown class="px-10">
                                    <x-slot name="trigger">
                                        <button>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                    </x-slot>
                                    <!-- Reply -->
                                    <x-slot name="content">
                                        <form method="POST" action="{{ route('files.comment', $file->id) }}">
                                            @csrf
                                            @method('put')
                                            <x-dropdown-link :href="route('files.comment', $file->id)" onclick="event.preventDefault(); this.closest('form').submit();">
                                                {{ __('Reply') }}
                                            </x-dropdown-link>
                                            <input type='hidden' , name="reply_id" value="{{ $comment['id'] }}" />
                                        </form>
                                        <!-- Delete Comment -->
                                        @if ($comment['user']->is(auth()->user()))
                                        <form method="POST" action="{{ route('files.comment_destroy', [$file->id, $comment['id']]) }}">
                                            @csrf
                                            @method('delete')
                                            <x-dropdown-link :href="route('files.comment_destroy', [$file->id, $comment['id']])" onclick="event.preventDefault(); this.closest('form').submit();">
                                                {{ __('Delete') }}
                                            </x-dropdown-link>
                                        </form>
                                        @endif
                                    </x-slot>
                                </x-dropdown>
                                <x-input-error :messages="$errors->get('delete')" class="mt-2" />
                                <!-- If reply -->
                                @if (floatval($reply_id) == floatval($comment['id']))
                                <div>
                                    <form method="post" action="{{ route('files.subcomment', [$file->id, $comment['id']])}}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        <div class="px-50 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                                            <!-- Text -->
                                            <textarea name="subcomment" placeholder="{{ __('Reply') }}" class="block w-full border-gray-500 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-2 bg-gray-300">{{ old('subcomment') }}</textarea>
                                            <x-input-error :messages="$errors->get('subcomment')" class="mt-2" />
                                        </div>
                                        <input type='hidden' , name="new_id" value="{{ $comment['subcomments']->max('id')+1 }}" />
                                        <div class="p-2 px-10">
                                            <!-- Publish button -->
                                            <x-primary-button>{{ __('Publish') }}</x-primary-button>
                                        </div>
                                    </form>
                                    <form class="flex px-50" method="post" action="{{ route('files.comment', [$file->id,])}}" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        <div class="p-2 px-10">
                                            <!-- Cancel button -->
                                            <x-secondary-button type='submit'>{{ __('Cancel') }}</x-secondary-button>
                                        </div>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-5">
                            <!-- Subcomment list -->
                            <div class="px-5 inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 ">
                                <!-- Comment count-->
                                {{ __('Replies: ')}} {{ sizeof($comment['subcomments']) }}
                            </div>
                            @foreach($comment['subcomments'] as $subcomment)
                            <div class="px-5 py-2 flex">
                                <div>
                                    <div>
                                        <x-nav-link :href="route('user', $subcomment['user'])" :active="request()->routeIs('user')">
                                            {{ $subcomment['user']->name }}
                                        </x-nav-link>
                                        &middot; {{ $subcomment['date']}}
                                    </div>
                                    <div class="px-5">
                                        {{ $subcomment['text']}}
                                    </div>
                                </div>
                                <div class="col">
                                    <!-- Dropdown -->
                                    <x-dropdown class="px-10">
                                        <x-slot name="trigger">
                                            <button>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                </svg>
                                            </button>
                                        </x-slot>
                                        <x-slot name="content">
                                            <!-- Delete Comment -->
                                            @if ($subcomment['user']->is(auth()->user()))
                                            <form method="POST" action="{{ route('files.subcomment_destroy', [$file->id, $comment['id'], $subcomment['id']]) }}">
                                                @csrf
                                                @method('delete')
                                                <x-dropdown-link :href="route('files.subcomment_destroy', [$file->id, $comment['id'], $subcomment['id']])" onclick="event.preventDefault(); this.closest('form').submit();">
                                                    {{ __('Delete') }}
                                                </x-dropdown-link>
                                            </form>
                                            @endif
                                        </x-slot>
                                    </x-dropdown>
                                    <x-input-error :messages="$errors->get('delete')" class="mt-2" />
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>

</x-app-layout>