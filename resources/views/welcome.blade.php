<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="antialiased">
    <div class="max-w-7xl mx-auto p-6 lg:p-8">
        <div class="flex flex-col justify-center items-center">
            <h1 class="font-light text-8xl">MyGym</h1>
            <div class="mt-8">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="px-4 py-2 bg-purple-600 border  text-white uppercase rounded-md">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 bg-purple-600 text-white uppercase rounded-md">Log In</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</body>

</html>
