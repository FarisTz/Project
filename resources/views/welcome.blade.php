<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>inventory management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- App css -->
        <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />


    </head>
    <body class="bg-[#FDFDFC] items-center lg:justify-center min-h-screen flex-col">

        <center style=" margin: auto; padding-top: 100px; width: 70%; " >
            <img width="200" src="{{ asset('logo.png') }}" alt="Logo" class="mb-4 ">
            <h1 class="text-3xl color font-bold mb-2">Welcome to Inventory Management System</h1>
            <p class="text-lg text-gray-600 mb-6">Your journey starts here.</p>



           @if (Route::has('login'))


                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="btn btn-primary"
                        >
                            Get Started
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="btn btn-primary"
                        >
                             Get Started
                        </a>

                    @endauth

            @endif
        </center>


    </body>
</html>
