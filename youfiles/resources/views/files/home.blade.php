<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Home') }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="p-6 font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Welcome, ") }} {{ Auth::user()->name }} {{ __("!") }}
        </div>
        <div class="container">
            <div class="row flex">
                @php($c = 0)
                @foreach ($files as $file)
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