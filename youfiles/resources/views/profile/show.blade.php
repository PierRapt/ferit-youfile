<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        @if (Auth::user()->id == $user->id)
        <!-- Profile edit Button -->
        <div class="px-10">
            <form method="GET" action="{{ route('profile.edit') }}">
                @csrf
                <x-primary-button class="mt-4">{{ __('Edit the profile') }}</x-primary-button>
            </form>
        </div>
        @endif
        <div class="mt-6 bg-white shadow-sm rounded-lg divide-y">
            <div class="p-6 flex space-x-2">
                <div class="flex-1">
                    <div class="justify-between items-center">
                        <div>
                            <p class="text-gray-800 font-semibold">{{ $user->name }}</p>
                            <p class="text-gray-800">{{ $user->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="container">
            <div class="row flex mx-auto">
                @php($c = 0)
                @foreach ($user->files as $file)
                @php($c++)
                <div class="col p-6">
                    @include('files.file_preview')
                </div>
                @if ($c % 4 == 0)
            </div>
            <div class="row flex">
                @endif
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>