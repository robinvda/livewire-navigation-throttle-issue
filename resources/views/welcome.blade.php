<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @livewireStyles
    </head>
    <body>
        Hello world!

        <a id="a" wire:navigate href="{{ route('settings') }}">Settings</a>

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        <livewire:john-doe />

        @livewireScripts

        <script>
            (() => {
                // Livewire.navigate('/settings');
            })();
        </script>
    </body>
</html>
