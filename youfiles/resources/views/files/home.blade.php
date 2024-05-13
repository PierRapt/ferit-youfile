<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 font-semibold text-xl text-gray-800 leading-tight">
                {{ __("Welcome, ") }} {{ Auth::user()->name }} {{ __("!") }}
            </div>
            <div>
                @foreach ($files as $file)
                @include('files.file_preview')
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>