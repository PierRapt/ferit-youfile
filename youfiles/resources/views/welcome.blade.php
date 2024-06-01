<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-withe text-white/50">
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50 min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20]">
        <img id="background" class="absolute" src="{{ asset('pictures\home_back.jpg') }}" />
        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">

                </header>

                <main class="mt-6">
                    <div class="mt-6 p-6 bg-white shadow-sm rounded-lg divide-y">
                        <div class='flex'>
                            <div class="flex lg:justify-center lg:col-start-2">
                                <img src="{{ asset('pictures/YouFile_logo.png') }}" alt="YouFile" class="block h-32 w-auto fill-current text-gray-800" />
                            </div>
                            <!-- Language Dropdown -->
                            @include('layouts.lang')
                        </div>
                        <div class="py-6 flex lg:justify-center lg:col-start-2">
                            <div class="flex grid gap-6 lg:grid-cols-2 lg:gap-8">
                                @auth
                                <form method="GET" action="{{ url('/dashboard') }}">
                                    @csrf
                                    <button class="mt-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" type='submit'>
                                        {{ __('Home') }}
                                    </button>
                                </form>
                                @else
                                <form method="GET" action="{{ route('login') }}">
                                    @csrf
                                    <button class="mt-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" type='submit'>
                                        {{ __('Log in') }}
                                    </button>
                                </form>

                                @if (Route::has('register'))
                                <form method="GET" action="{{ route('register') }}">
                                    @csrf
                                    <button class="mt-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" type='submit'>
                                        {{ __('Register') }}
                                    </button>
                                </form>
                                @endif
                                @endauth
                            </div>
                        </div>
                        <div class="text-center text-sm text-black dark:text-black/70">
                            Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</body>


</html>