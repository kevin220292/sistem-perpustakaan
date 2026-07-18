<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Perpustakaan') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-canvas-subdued font-sans antialiased">
        <div class="flex min-h-screen items-center justify-center">
            <div class="w-full max-w-sm rounded-sm border border-border bg-surface-1 px-8 py-10 shadow-elevated">
                <div class="mb-6 flex justify-center">
                    <a href="/">
                        <x-application-logo class="h-10 w-10 fill-current text-primary" />
                    </a>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
