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
                                <div class="p-6 space-x-2">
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
        <div class="p-6 flex space-x-2">
            <div class="flex-1">
                <div class="justify-between items-center">
                    @if ($error != "")
                    <p class="text-sm text-red-600 space-y-1">$error</p>
                    @else
                    {{ __('Comments: ')}} {{ sizeof($comments) }}
                    <form method="post" action="{{ route('files.comment', $file->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="mt-8  p-6 space-x-2 mt-6 bg-white shadow-sm rounded-lg divide-y">
                            <!-- Text -->
                            <textarea name="comment" placeholder="{{ __('Add a comment...') }}" class="block w-full border-gray-500 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-2 bg-gray-300">{{ old('comment') }}</textarea>
                            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                        </div>
                        <input type='hidden' , name="new_id" value="{{ $comments->max('id')+1 }}" />
                        <div class="mt-8">
                            <!-- Publish button -->
                            <x-primary-button>{{ __('Publish') }}</x-primary-button>
                        </div>

                    </form>
                    @foreach($comments as $comment)
                    <div>
                        <div>
                            {{ User::find($comment['user_id'])->name }} &middot; {{ $comment['date']}}
                        </div>
                        <div>
                            {{ $comment['text']}}
                        </div>
                        <div>
                            @foreach($comment['subcomments'] as $comment)
                            <div>
                                <div>
                                    {{ User::find($comment['user_id'])->name }} &middot; {{ $comment['date']}}
                                </div>
                                <div>
                                    {{ $comment['text']}}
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