<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Required for Breeze Navbar styling & dropdown/mobile interactivity -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="/app.css" />

</head>

<body class="font-sans antialiased">

    <div class="min-h-screen bg-gray-100">

        <!-- Include the Breeze Navbar -->
        @include('layouts.navigation')

        <main>

            <?php echo $slot ?>

        </main>

    </div>

   
    <footer class="bg-gray-900 text-gray-300 py-6 mt-10 footer">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <p class="text-sm">
            &copy; {{ date('Y') }} Post Management App.
            All rights reserved.
        </p>

        <p class="text-xs text-purple-200 mt-2">
            Built with Laravel and Tailwind CSS.
        </p>

    </div>
</footer>

</body>

</html>